<?php

namespace App\Support;

/**
 * Konverter PNG RGBA/Grayscale-Alpha/Palette ke PNG 24-bit RGB (di atas latar putih) murni PHP (zlib)
 * beserta pengecilan dimensi (downscale) otomatis agar ukuran memori & PDF DomPDF tetap ringan.
 */
class PngNormalizer
{
    public static function toRgbPng(string $bytes, int $maxDim = 160): string
    {
        $sig = "\x89PNG\r\n\x1a\n";
        if (substr($bytes, 0, 8) !== $sig) {
            return $bytes;
        }

        $len = strlen($bytes);
        $p = 8;
        $w = $h = $bitDepth = $colorType = $interlace = 0;
        $idat = '';
        $plte = '';
        $trns = '';

        while ($p + 8 <= $len) {
            $chunkLen = unpack('N', substr($bytes, $p, 4))[1];
            $type = substr($bytes, $p + 4, 4);
            $data = substr($bytes, $p + 8, $chunkLen);
            $p += 12 + $chunkLen;

            if ($type === 'IHDR') {
                $ihdr = unpack('Nwidth/Nheight/CbitDepth/CcolorType/Ccomp/Cfilter/Cinterlace', $data);
                $w = $ihdr['width'];
                $h = $ihdr['height'];
                $bitDepth = $ihdr['bitDepth'];
                $colorType = $ihdr['colorType'];
                $interlace = $ihdr['interlace'];
            } elseif ($type === 'PLTE') {
                $plte = $data;
            } elseif ($type === 'tRNS') {
                $trns = $data;
            } elseif ($type === 'IDAT') {
                $idat .= $data;
            } elseif ($type === 'IEND') {
                break;
            }
        }

        $needsAlphaComposite = in_array($colorType, [4, 6], true) || ($colorType === 3 && $trns !== '');
        $needsResize = $maxDim > 0 && ($w > $maxDim || $h > $maxDim);

        if ((! $needsAlphaComposite && ! $needsResize) || $bitDepth !== 8 || $interlace !== 0 || $w <= 0 || $h <= 0 || ! in_array($colorType, [0, 2, 3, 4, 6], true)) {
            return $bytes;
        }

        $raw = @zlib_decode($idat);
        if ($raw === false) {
            $raw = @gzuncompress($idat);
        }
        if ($raw === false) {
            return $bytes;
        }

        $bpp = match ($colorType) {
            6 => 4,
            2 => 3,
            4 => 2,
            default => 1,
        };
        $stride = $w * $bpp;
        if (strlen($raw) < ($stride + 1) * $h) {
            return $bytes;
        }

        if ($needsResize) {
            if ($w >= $h) {
                $targetW = $maxDim;
                $targetH = max(1, (int) round($h * $maxDim / $w));
            } else {
                $targetH = $maxDim;
                $targetW = max(1, (int) round($w * $maxDim / $h));
            }
        } else {
            $targetW = $w;
            $targetH = $h;
        }

        // Petakan baris & kolom target ke koordinat sumber
        $sampleRows = [];
        for ($ty = 0; $ty < $targetH; $ty++) {
            $sy = min($h - 1, (int) floor($ty * $h / $targetH));
            $sampleRows[$sy][] = $ty;
        }
        $sampleCols = [];
        for ($tx = 0; $tx < $targetW; $tx++) {
            $sampleCols[$tx] = min($w - 1, (int) floor($tx * $w / $targetW));
        }

        $prevLine = array_fill(0, $stride, 0);
        $curLine = array_fill(0, $stride, 0);
        $outRaw = '';
        $pos = 0;

        for ($y = 0; $y < $h; $y++) {
            $filter = ord($raw[$pos++]);
            for ($i = 0; $i < $stride; $i++) {
                $x = ord($raw[$pos++]);
                $a = $i >= $bpp ? $curLine[$i - $bpp] : 0;
                $b = $prevLine[$i];
                $c = $i >= $bpp ? $prevLine[$i - $bpp] : 0;

                $curLine[$i] = match ($filter) {
                    1 => ($x + $a) & 0xFF,
                    2 => ($x + $b) & 0xFF,
                    3 => ($x + (($a + $b) >> 1)) & 0xFF,
                    4 => ($x + self::paeth($a, $b, $c)) & 0xFF,
                    default => $x,
                };
            }

            if (isset($sampleRows[$y])) {
                $rowBytes = ["\x00"];
                foreach ($sampleCols as $sx) {
                    $idx = $sx * $bpp;
                    if ($colorType === 6) {
                        $r = $curLine[$idx];
                        $g = $curLine[$idx + 1];
                        $b = $curLine[$idx + 2];
                        $al = $curLine[$idx + 3];
                        if ($al === 255) {
                            $rowBytes[] = chr($r).chr($g).chr($b);
                        } elseif ($al === 0) {
                            $rowBytes[] = "\xFF\xFF\xFF";
                        } else {
                            $inv = 255 - $al;
                            $rowBytes[] = chr((int) (($r * $al + 255 * $inv) / 255))
                                .chr((int) (($g * $al + 255 * $inv) / 255))
                                .chr((int) (($b * $al + 255 * $inv) / 255));
                        }
                    } elseif ($colorType === 2) {
                        $rowBytes[] = chr($curLine[$idx]).chr($curLine[$idx + 1]).chr($curLine[$idx + 2]);
                    } elseif ($colorType === 4) {
                        $g = $curLine[$idx];
                        $al = $curLine[$idx + 1];
                        $c = (int) (($g * $al + 255 * (255 - $al)) / 255);
                        $ch = chr($c);
                        $rowBytes[] = $ch.$ch.$ch;
                    } elseif ($colorType === 3) {
                        $pIdx = $curLine[$idx];
                        $r = ord($plte[$pIdx * 3] ?? "\xFF");
                        $g = ord($plte[$pIdx * 3 + 1] ?? "\xFF");
                        $b = ord($plte[$pIdx * 3 + 2] ?? "\xFF");
                        $al = isset($trns[$pIdx]) ? ord($trns[$pIdx]) : 255;
                        $inv = 255 - $al;
                        $rowBytes[] = chr((int) (($r * $al + 255 * $inv) / 255))
                            .chr((int) (($g * $al + 255 * $inv) / 255))
                            .chr((int) (($b * $al + 255 * $inv) / 255));
                    } else {
                        $ch = chr($curLine[$idx]);
                        $rowBytes[] = $ch.$ch.$ch;
                    }
                }
                $encodedRow = implode('', $rowBytes);
                foreach ($sampleRows[$y] as $_) {
                    $outRaw .= $encodedRow;
                }
            }
            $prevLine = $curLine;
        }

        $newIhdr = pack('NNCCCCC', $targetW, $targetH, 8, 2, 0, 0, 0);
        $newIdat = gzcompress($outRaw, 6);

        return $sig
            .self::chunk('IHDR', $newIhdr)
            .self::chunk('IDAT', $newIdat)
            .self::chunk('IEND', '');
    }

    private static function paeth(int $a, int $b, int $c): int
    {
        $p = $a + $b - $c;
        $pa = abs($p - $a);
        $pb = abs($p - $b);
        $pc = abs($p - $c);
        if ($pa <= $pb && $pa <= $pc) {
            return $a;
        }

        return $pb <= $pc ? $b : $c;
    }

    private static function chunk(string $type, string $data): string
    {
        return pack('N', strlen($data)).$type.$data.pack('N', crc32($type.$data));
    }
}
