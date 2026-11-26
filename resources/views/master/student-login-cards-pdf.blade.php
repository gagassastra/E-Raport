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
            font-size: 9.5px;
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
            padding-bottom: 4px;
            margin-bottom: 6px;
            font-size: 9px;
            color: #334155;
        }
        .sheet-head table {
            width: 100%;
            border-collapse: collapse;
        }
        .sheet-title {
            font-size: 11px;
            font-weight: bold;
            color: #0b2a5b;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        table.grid-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 4mm 3.5mm;
            margin: -2mm -4mm;
        }
        td.card-cell {
            width: 50%;
            vertical-align: top;
        }
        .cut-box {
            border: 1px dashed #94a3b8;
            padding: 2.5px;
            border-radius: 7px;
            page-break-inside: avoid;
        }
        .login-card {
            border: 1.5px solid #0b2a5b;
            border-radius: 5px;
            background: #ffffff;
            overflow: hidden;
        }
        .card-head {
            background: #0b2a5b;
            color: #ffffff;
            padding: 5px 8px;
            border-bottom: 2px solid #d97706;
        }
        .card-head table {
            width: 100%;
            border-collapse: collapse;
        }
        .card-head td {
            vertical-align: middle;
        }
        .logo-img {
            width: 26px;
            height: 26px;
        }
        .logo-badge {
            width: 24px;
            height: 24px;
            line-height: 24px;
            text-align: center;
            border-radius: 50%;
            background: #ffffff;
            color: #0b2a5b;
            font-weight: bold;
            font-size: 8px;
        }
        .card-title {
            font-size: 9.5px;
            font-weight: bold;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: #ffffff;
        }
        .card-sub {
            font-size: 7.8px;
            color: #dbeafe;
            margin-top: 1px;
        }
        .card-body {
            padding: 5px 8px 4px;
        }
        table.bio {
            width: 100%;
            border-collapse: collapse;
        }
        table.bio td {
            padding: 1.2px 2px;
            vertical-align: top;
            font-size: 8.6px;
            line-height: 1.25;
        }
        table.bio td.k {
            width: 66px;
            color: #475569;
            white-space: nowrap;
        }
        table.bio td.s {
            width: 7px;
            text-align: center;
            color: #475569;
        }
        table.bio td.v {
            color: #0f172a;
            font-weight: bold;
        }
        .cred-wrap {
            margin: 4px 8px 4px;
            border: 1px solid #93c5fd;
            background: #f0f7ff;
            border-radius: 4px;
            padding: 4px 6px;
        }
        .cred-wrap table {
            width: 100%;
            border-collapse: collapse;
        }
        .cred-row td {
            padding: 1.2px 2px;
            font-size: 8.5px;
            vertical-align: middle;
        }
        .cred-lbl {
            width: 58px;
            color: #1e3a8a;
            font-weight: bold;
            white-space: nowrap;
        }
        .cred-sep {
            width: 6px;
            text-align: center;
            color: #1e3a8a;
        }
        .cred-val {
            font-family: "Courier New", Courier, monospace;
            font-size: 9.5px;
            font-weight: bold;
            color: #0b2a5b;
            background: #ffffff;
            border: 1px solid #bfdbfe;
            border-radius: 3px;
            padding: 1px 5px;
            letter-spacing: 0.3px;
        }
        .cred-url {
            font-size: 7.6px;
            color: #1e40af;
            word-break: break-all;
        }
        .qr-cell {
            width: 44px;
            text-align: center;
            vertical-align: middle;
            padding-left: 4px;
        }
        .qr-cell img {
            width: 40px;
            height: 40px;
        }
        .qr-cap {
            font-size: 6.3px;
            color: #475569;
            margin-top: 1px;
        }
        .card-foot {
            padding: 0 8px 4px;
            font-size: 7.1px;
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
        <div class="sheet-title">Kartu Login Peserta Didik — {{ $school->nama_lembaga }}</div>
    </div>
    <div class="empty-state">Tidak ada data peserta didik untuk dicetak.</div>
@else
    @foreach($pages as $pIdx => $pageCards)
        <div class="page {{ $loop->last ? 'last' : '' }}">
            <div class="sheet-head">
                <table>
                    <tr>
                        <td>
                            <span class="sheet-title">Kartu Login E-Raport Peserta Didik — {{ $school->nama_lembaga }}</span>
                        </td>
                        <td style="text-align:right">
                            Total: {{ count($cards) }} kartu · Halaman {{ $pIdx + 1 }} dari {{ count($pages) }} (A4)
                        </td>
                    </tr>
                </table>
            </div>

            <table class="grid-table">
                @foreach(array_chunk($pageCards, 2) as $pair)
                    <tr>
                        @foreach($pair as $c)
                            <td class="card-cell">
                                <div class="cut-box">
                                    <div class="login-card">
                                        <div class="card-head">
                                            <table>
                                                <tr>
                                                    <td style="width:30px">
                                                        @if(!empty($logoDataUri))
                                                            <img class="logo-img" src="{{ $logoDataUri }}" alt="Logo">
                                                        @else
                                                            <div class="logo-badge">PK</div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="card-title">Kartu Login Peserta Didik</div>
                                                        <div class="card-sub">E-Raport {{ $school->nama_lembaga }}@if($school->npsn) · NPSN {{ $school->npsn }}@endif</div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>

                                        <div class="card-body">
                                            <table class="bio">
                                                <tr>
                                                    <td class="k">Nama Lengkap</td>
                                                    <td class="s">:</td>
                                                    <td class="v">{{ \Illuminate\Support\Str::limit($c['nama'], 34) }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="k">NIS / NISN</td>
                                                    <td class="s">:</td>
                                                    <td class="v">{{ $c['nis'] }} / {{ $c['nisn'] }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="k">Program</td>
                                                    <td class="s">:</td>
                                                    <td class="v">{{ $c['program'] }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="k">Kelas / TA</td>
                                                    <td class="s">:</td>
                                                    <td class="v">{{ $c['kelas'] }} · TA {{ $c['tahun_ajaran'] }}</td>
                                                </tr>
                                            </table>
                                        </div>

                                        <div class="cred-wrap">
                                            <table>
                                                <tr>
                                                    <td>
                                                        <table>
                                                            <tr class="cred-row">
                                                                <td class="cred-lbl">Portal Login</td>
                                                                <td class="cred-sep">:</td>
                                                                <td class="cred-url">{{ $c['login_url'] }}</td>
                                                            </tr>
                                                            <tr class="cred-row">
                                                                <td class="cred-lbl">Username</td>
                                                                <td class="cred-sep">:</td>
                                                                <td><span class="cred-val">{{ $c['username'] }}</span></td>
                                                            </tr>
                                                            <tr class="cred-row">
                                                                <td class="cred-lbl">Kata Sandi</td>
                                                                <td class="cred-sep">:</td>
                                                                <td><span class="cred-val">{{ $c['password'] }}</span></td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                    @if(!empty($qrLogin))
                                                        <td class="qr-cell">
                                                            <img src="{{ $qrLogin }}" alt="QR Login">
                                                            <div class="qr-cap">Scan Portal</div>
                                                        </td>
                                                    @endif
                                                </tr>
                                            </table>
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
