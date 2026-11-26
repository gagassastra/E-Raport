<?php

namespace App\Services;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class QrService
{
    /** QR Code (SVG vektor, tanpa ekstensi GD) sebagai data URI. */
    public static function svgDataUri(string $text, int $size = 220): string
    {
        $renderer = new ImageRenderer(new RendererStyle($size, 1), new SvgImageBackEnd);
        $svg = (new Writer($renderer))->writeString($text);

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }

    /**
     * QR Code sebagai PNG 24-bit RGB data URI (murni PHP + zlib, tanpa ekstensi GD).
     * Sangat ringan untuk cetak massal ratusan kartu di DomPDF karena Cpdf menyimpan PNG cukup 1 kali (XObject).
     */
    public static function pngDataUri(string $text, int $scale = 3, int $margin = 1): string
    {
        $matrix = Encoder::encode($text, ErrorCorrectionLevel::L())->getMatrix();
        $mw = $matrix->getWidth();
        $mh = $matrix->getHeight();
        $scale = max(1, $scale);
        $margin = max(0, $margin);

        $w = ($mw + $margin * 2) * $scale;
        $h = ($mh + $margin * 2) * $scale;

        $white = str_repeat("\xFF\xFF\xFF", $scale);
        $black = str_repeat("\x0B\x2A\x5B", $scale);
        $blankRow = "\x00".str_repeat("\xFF\xFF\xFF", $w);
        $outRaw = str_repeat($blankRow, $margin * $scale);

        for ($y = 0; $y < $mh; $y++) {
            $line = "\x00".str_repeat($white, $margin);
            for ($x = 0; $x < $mw; $x++) {
                $line .= $matrix->get($x, $y) === 1 ? $black : $white;
            }
            $line .= str_repeat($white, $margin);
            $outRaw .= str_repeat($line, $scale);
        }

        $outRaw .= str_repeat($blankRow, $margin * $scale);

        $sig = "\x89PNG\r\n\x1a\n";
        $ihdr = pack('NNCCCCC', $w, $h, 8, 2, 0, 0, 0);
        $idat = gzcompress($outRaw, 6);

        $png = $sig
            .self::chunk('IHDR', $ihdr)
            .self::chunk('IDAT', $idat)
            .self::chunk('IEND', '');

        return 'data:image/png;base64,'.base64_encode($png);
    }

    private static function chunk(string $type, string $data): string
    {
        return pack('N', strlen($data)).$type.$data.pack('N', crc32($type.$data));
    }
}
