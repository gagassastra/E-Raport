<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kartu Login Peserta Didik — {{ $school->nama_lembaga }}</title>
    <style>
        @page { size: A4 portrait; margin: 9mm 10mm; }
        body {
            margin: 0;
            padding: 0;
            font-family: Helvetica, Arial, sans-serif;
            font-size: 9px;
            color: #111827;
        }
        .page {
            width: 100%;
            page-break-after: always;
        }
        .page.last {
            page-break-after: auto;
        }
        .sheet-head {
            border-bottom: 1.5px solid #0b2a5b;
            padding-bottom: 3px;
            margin-bottom: 6px;
            font-size: 8.5px;
            color: #334155;
        }
        .sheet-title {
            font-size: 10.5px;
            font-weight: bold;
            color: #0b2a5b;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .sheet-meta {
            float: right;
            color: #475569;
            font-size: 8.5px;
        }
        table.grid-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 3.5mm 3mm;
            margin: -1.5mm -3.5mm;
        }
        td.card-cell {
            width: 50%;
            vertical-align: top;
        }
        .cut-box {
            border: 1px dashed #94a3b8;
            padding: 2px;
            border-radius: 5px;
            page-break-inside: avoid;
        }
        .login-card {
            border: 1.5px solid #0b2a5b;
            border-radius: 4px;
            background: #ffffff;
        }
        .card-head {
            background: #0b2a5b;
            color: #ffffff;
            padding: 5px 8px;
            border-bottom: 2px solid #d97706;
        }
        .logo-img {
            width: 24px;
            height: 24px;
            float: left;
            margin-right: 7px;
        }
        .logo-badge {
            width: 22px;
            height: 22px;
            line-height: 22px;
            text-align: center;
            border-radius: 50%;
            background: #ffffff;
            color: #0b2a5b;
            font-weight: bold;
            font-size: 8px;
            float: left;
            margin-right: 7px;
        }
        .card-title {
            font-size: 9.2px;
            font-weight: bold;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            color: #ffffff;
        }
        .card-sub {
            font-size: 7.5px;
            color: #dbeafe;
            margin-top: 1px;
        }
        .card-body {
            padding: 5px 8px 3px;
        }
        .bio-line {
            font-size: 8.4px;
            line-height: 1.38;
            color: #0f172a;
        }
        .bio-k {
            display: inline-block;
            width: 66px;
            color: #475569;
        }
        .bio-v {
            font-weight: bold;
            color: #0f172a;
        }
        .cred-wrap {
            margin: 3px 8px 4px;
            border: 1px solid #93c5fd;
            background: #f0f7ff;
            border-radius: 4px;
            padding: 4px 6px;
            position: relative;
        }
        .qr-float {
            float: right;
            width: 42px;
            text-align: center;
            margin-left: 4px;
        }
        .qr-float img {
            width: 38px;
            height: 38px;
        }
        .qr-cap {
            font-size: 6px;
            color: #475569;
            margin-top: 1px;
        }
        .cred-line {
            font-size: 8.3px;
            line-height: 1.48;
        }
        .cred-lbl {
            display: inline-block;
            width: 58px;
            color: #1e3a8a;
            font-weight: bold;
        }
        .cred-val {
            font-family: "Courier New", Courier, monospace;
            font-size: 9px;
            font-weight: bold;
            color: #0b2a5b;
            background: #ffffff;
            border: 1px solid #bfdbfe;
            border-radius: 2px;
            padding: 0 4px;
        }
        .cred-url {
            font-size: 7.3px;
            color: #1e40af;
        }
        .card-foot {
            clear: both;
            padding: 0 8px 4px;
            font-size: 6.9px;
            color: #475569;
            line-height: 1.25;
        }
        .empty-state {
            border: 1px dashed #94a3b8;
            padding: 24px;
            text-align: center;
            color: #475569;
            font-size: 11px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
@php($pages = array_chunk($cards, 8))
@if(count($pages) === 0)
    <div class="sheet-head">
        <span class="sheet-title">Kartu Login Peserta Didik — {{ $school->nama_lembaga }}</span>
    </div>
    <div class="empty-state">Tidak ada data peserta didik untuk dicetak.</div>
@else
    @foreach($pages as $pIdx => $pageCards)
        <div class="page {{ $loop->last ? 'last' : '' }}">
            <div class="sheet-head">
                <span class="sheet-meta">Total: {{ count($cards) }} kartu · Halaman {{ $pIdx + 1 }}/{{ count($pages) }} (A4)</span>
                <span class="sheet-title">Kartu Login E-Raport Peserta Didik — {{ $school->nama_lembaga }}</span>
            </div>

            <table class="grid-table">
                @foreach(array_chunk($pageCards, 2) as $pair)
                    <tr>
                        @foreach($pair as $c)
                            <td class="card-cell">
                                <div class="cut-box">
                                    <div class="login-card">
                                        <div class="card-head">
                                            @if(!empty($logoDataUri))
                                                <img class="logo-img" src="{{ $logoDataUri }}" alt="Logo">
                                            @else
                                                <div class="logo-badge">PK</div>
                                            @endif
                                            <div class="card-title">Kartu Login Peserta Didik</div>
                                            <div class="card-sub">E-Raport {{ $school->nama_lembaga }}@if($school->npsn) · NPSN {{ $school->npsn }}@endif</div>
                                        </div>

                                        <div class="card-body">
                                            <div class="bio-line"><span class="bio-k">Nama Lengkap</span>: <span class="bio-v">{{ \Illuminate\Support\Str::limit($c['nama'], 32) }}</span></div>
                                            <div class="bio-line"><span class="bio-k">NIS / NISN</span>: <span class="bio-v">{{ $c['nis'] }} / {{ $c['nisn'] }}</span></div>
                                            <div class="bio-line"><span class="bio-k">Program</span>: <span class="bio-v">{{ $c['program'] }}</span></div>
                                            <div class="bio-line"><span class="bio-k">Kelas / TA</span>: <span class="bio-v">{{ $c['kelas'] }} · TA {{ $c['tahun_ajaran'] }}</span></div>
                                        </div>

                                        <div class="cred-wrap">
                                            @if(!empty($qrLogin))
                                                <div class="qr-float">
                                                    <img src="{{ $qrLogin }}" alt="QR Login">
                                                    <div class="qr-cap">Scan Portal</div>
                                                </div>
                                            @endif
                                            <div class="cred-line"><span class="cred-lbl">Portal Login</span>: <span class="cred-url">{{ $c['login_url'] }}</span></div>
                                            <div class="cred-line"><span class="cred-lbl">Username</span>: <span class="cred-val">{{ $c['username'] }}</span></div>
                                            <div class="cred-line"><span class="cred-lbl">Kata Sandi</span>: <span class="cred-val">{{ $c['password'] }}</span></div>
                                        </div>

                                        <div class="card-foot">
                                            Gunakan Username &amp; Kata Sandi di atas untuk masuk ke Portal Peserta Didik E-Raport. Simpan kartu ini dengan baik.
                                        </div>
                                    </div>
                                </div>
                            </td>
                        @endforeach
                        @if(count($pair) === 1)
                            <td class="card-cell"></td>
                        @endif
                    </tr>
                @endforeach
            </table>
        </div>
    @endforeach
@endif
</body>
</html>
