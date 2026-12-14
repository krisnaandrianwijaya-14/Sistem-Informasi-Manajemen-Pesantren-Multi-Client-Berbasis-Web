<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Surat Izin {{ $leave->permit_code }}</title>
    <style>
        body {
            margin: 0;
            background: #eef2f5;
            color: #111827;
            font-family: "Times New Roman", Georgia, serif;
            font-size: 11.5pt;
            line-height: 1.35;
        }
        .print-toolbar {
            width: 210mm;
            margin: 10px auto 8px;
            text-align: right;
        }
        .print-button {
            min-height: 44px;
            border: 1px solid #1f2937;
            border-radius: 4px;
            background: #ffffff;
            color: #111827;
            padding: 8px 16px;
            font-family: Arial, sans-serif;
            font-weight: 700;
            cursor: pointer;
        }
        .sheet {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto 16px;
            box-sizing: border-box;
            background: #ffffff;
            padding: 12mm 14mm 10mm;
        }
        .letterhead {
            border-bottom: 4px double #111827;
            text-align: center;
            padding-bottom: 6px;
            margin-bottom: 10px;
        }
        .letterhead h1 {
            margin: 0;
            font-family: "Times New Roman", Georgia, serif;
            font-size: 16pt;
            line-height: 1.15;
            text-transform: uppercase;
        }
        .letterhead .bureau {
            margin-top: 3px;
            font-family: Arial, sans-serif;
            font-size: 10.5pt;
            font-weight: 700;
            letter-spacing: 0.2px;
        }
        .letterhead .contact {
            margin: 2px 0 0;
            font-family: Arial, sans-serif;
            font-size: 8.5pt;
        }
        .letter-title {
            margin: 8px 0 4px;
            text-align: center;
        }
        .letter-title h2 {
            display: inline-block;
            margin: 0;
            border-bottom: 1px solid #111827;
            padding: 0 3px 2px;
            font-family: "Times New Roman", Georgia, serif;
            font-size: 14pt;
        }
        .letter-number {
            margin: 3px 0 8px;
            text-align: center;
            font-family: Arial, sans-serif;
            font-size: 10.5pt;
        }
        .opening, .closing {
            margin: 7px 0;
            text-align: justify;
        }
        .biodata {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin: 8px 0 9px;
        }
        .biodata td {
            padding: 3px 2px;
            vertical-align: top;
            line-height: 1.25;
        }
        .biodata .label { width: 32%; }
        .biodata .colon { width: 3%; text-align: center; }
        .biodata .value { width: 65%; font-weight: 600; }
        .status-row {
            width: 100%;
            border-collapse: collapse;
            margin: 6px 0 8px;
        }
        .status-row td {
            border: 1px solid #111827;
            padding: 6px 8px;
            text-align: center;
            font-family: Arial, sans-serif;
            font-size: 9.5pt;
            font-weight: 800;
        }
        .bottom {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-top: 10px;
        }
        .bottom td {
            width: 50%;
            vertical-align: top;
            padding: 0;
        }
        .bottom .qr-side { padding-right: 8mm; }
        .bottom .signature-side {
            border-left: 1px solid #111827;
            padding-left: 8mm;
            text-align: center;
        }
        .qr-wrap { text-align: center; }
        .qr-wrap svg {
            display: block;
            width: 78px;
            height: 78px;
            margin: 0 auto 3px;
        }
        .qr-code {
            margin: 2px 0;
            font-family: "Courier New", monospace;
            font-size: 8.5pt;
            font-weight: 700;
            word-break: break-all;
        }
        .qr-note {
            margin: 3px 0 0;
            font-family: Arial, sans-serif;
            font-size: 8pt;
            text-align: center;
        }
        .signature-side p { margin: 2px 0; }
        .signature-space {
            height: 47px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            font-size: 9pt;
            font-weight: 700;
        }
        .validator-name {
            border-top: 1px solid #111827;
            display: inline-block;
            min-width: 55mm;
            padding-top: 3px;
            font-weight: 700;
        }
        @media print {
            @page { size: A4 portrait; margin: 15mm; }
            html, body {
                width: 180mm;
                height: 267mm;
                background: #ffffff;
                font-size: 10.5pt;
            }
            .print-toolbar { display: none; }
            .sheet {
                width: 180mm;
                min-height: 267mm;
                margin: 0;
                padding: 0;
            }
            .qr-wrap svg { width: 68px; height: 68px; }
            .signature-space { height: 38px; }
        }
    </style>
</head>
<body>
    <div class="print-toolbar print:hidden">
        <button type="button" class="print-button" onclick="window.print()">Cetak / Print</button>
    </div>
    <main class="sheet">
        <header class="letterhead">
            <h1>PONDOK PESANTREN {{ strtoupper($tenant['name'] ?? 'SISANTRI') }}</h1>
            <div class="bureau">BIRO KEAMANAN DAN KETERTIBAN (KAMTIB) ASRAMA</div>
            <p class="contact">
                @if(!empty($tenant['address']) || !empty($tenant['phone']))
                    {{ $tenant['address'] ?? '' }}@if(!empty($tenant['address']) && !empty($tenant['phone'])) &nbsp;|&nbsp; @endif{{ $tenant['phone'] ?? '' }}
                @else
                    Alamat dan kontak pondok belum tersedia
                @endif
            </p>
        </header>

        <div class="letter-title">
            <h2>SURAT IZIN KELUAR / PULANG SANTRI</h2>
        </div>
        <div class="letter-number">Nomor: {{ $leave->permit_code }}</div>

        <p class="opening">
            Assalamu'alaikum Warahmatullahi Wabarakatuh.<br>
            Yang bertanda tangan di bawah ini, Petugas Keamanan dan Ketertiban (Kamtib) Pondok Pesantren, menerangkan bahwa santri berikut telah memperoleh persetujuan Pengasuh untuk meninggalkan area pondok:
        </p>

        <table class="biodata" aria-label="Biodata dan detail izin">
            <colgroup>
                <col style="width: 32%">
                <col style="width: 3%">
                <col style="width: 65%">
            </colgroup>
            <tbody>
                <tr>
                    <td class="label">Nama Lengkap Santri</td><td class="colon">:</td><td class="value">{{ $leave->displayStudentName() }}</td>
                </tr>
                <tr>
                    <td class="label">Nomor Induk Santri (NIS)</td><td class="colon">:</td><td class="value">{{ $leave->student_nis_snapshot ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Gedung Asrama &amp; Kamar</td><td class="colon">:</td><td class="value">{{ $biodata['dormitory'] }} / {{ $biodata['room'] }}</td>
                </tr>
                <tr>
                    <td class="label">Nama Orang Tua / Wali</td><td class="colon">:</td><td class="value">{{ $biodata['guardian'] }}</td>
                </tr>
                <tr>
                    <td class="label">Jenis &amp; Tujuan Izin</td><td class="colon">:</td><td class="value">{{ str_replace('_', ' ', ucfirst($leave->leave_type)) }} / {{ $leave->destination }}</td>
                </tr>
                <tr>
                    <td class="label">Keperluan / Alasan</td><td class="colon">:</td><td class="value">{{ $leave->reason }}</td>
                </tr>
                <tr>
                    <td class="label">Waktu Keluar (Aktual / Rencana)</td><td class="colon">:</td><td class="value">{{ $leave->validated_at?->format('d/m/Y H:i') ?: $leave->start_at?->format('d/m/Y H:i') ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Batas Waktu Kembali</td><td class="colon">:</td><td class="value">{{ $leave->end_at?->format('d/m/Y H:i') ?: '-' }}</td>
                </tr>
            </tbody>
        </table>

        <table class="status-row" aria-label="Status persetujuan">
            <tbody>
                <tr>
                    <td>STATUS PERSETUJUAN: DISETUJUI PENGASUH &amp; TERVALIDASI KAMTIB</td>
                </tr>
            </tbody>
        </table>

        <p class="closing">
            Demikian surat izin ini diterbitkan untuk dipergunakan sebagaimana mestinya. Santri diwajibkan kembali ke pondok tepat waktu sesuai jadwal yang tertera serta menyerahkan kembali surat ini kepada petugas pos Kamtib saat tiba di gerbang.<br>
            Wassalamu'alaikum Warahmatullahi Wabarakatuh.
        </p>

        <table class="bottom">
            <tbody>
                <tr>
                    <td class="qr-side">
                        <div class="qr-wrap">
                            {!! $qrSvg !!}
                            <div class="qr-code">{{ $leave->permit_code }}</div>
                            <p class="qr-note">Pindai QR di Pos Gerbang Kamtib saat santri kembali ke pondok</p>
                        </div>
                    </td>
                    <td class="signature-side">
                        <p>{{ now()->translatedFormat('d F Y') }}</p>
                        <p><strong>Petugas Kamtib Gerbang</strong></p>
                        <div class="signature-space">Tervalidasi Sistem</div>
                        <div class="validator-name">{{ $validator->name ?? 'Nama Petugas Kamtib' }}</div>
                    </td>
                </tr>
            </tbody>
        </table>
    </main>
    <script>
        window.addEventListener('load', () => {
            window.print();
        });
    </script>
</body>
</html>
