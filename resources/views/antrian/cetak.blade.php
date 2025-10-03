<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Antrian - {{ $antrian->no_antrian }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #fff;
        }
        .ticket-container {
            max-width: 400px;
            margin: 0 auto;
            border: 2px solid #333;
            padding: 25px;
            text-align: center;
            background-color: white;
        }
        .header {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }
        .divider {
            border-top: 2px solid #333;
            margin: 15px 0;
        }
        .divider-dashed {
            border-top: 1px dashed #333;
            margin: 15px 0;
        }
        .puskesmas-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .kecamatan {
            font-size: 14px;
            margin-bottom: 15px;
        }
        .section-title {
            font-size: 14px;
            margin-bottom: 10px;
        }
        .jenis-layanan {
            font-size: 16px;
            font-weight: bold;
            margin: 10px 0;
            padding: 8px;
            background-color: #f0f0f0;
            border-radius: 4px;
        }
        .nomor-antrian {
            font-size: 42px;
            font-weight: bold;
            margin: 20px 0;
            color: #000;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            font-size: 14px;
        }
        .info-label {
            text-align: left;
            flex: 1;
        }
        .info-value {
            text-align: right;
            flex: 1;
            font-weight: bold;
        }
        .footer {
            font-size: 12px;
            margin-top: 20px;
            color: #666;
        }
        .print-instruction {
            font-size: 12px;
            color: #999;
            margin-top: 10px;
        }
        @media print {
            body {
                padding: 0;
            }
            .ticket-container {
                border: none;
                box-shadow: none;
            }
            .print-instruction {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="ticket-container">
        <!-- Header -->
        <div class="header">Nomor Antrian Anda</div>

        <div class="divider"></div>

        <!-- Info Puskesmas -->
        <div class="puskesmas-name">Puskesmas ABC</div>
        <div class="kecamatan">Kecamatan ABC</div>

        <div class="divider"></div>

        <!-- Jenis Layanan -->
        <div class="section-title">Jenis Layanan</div>
        <div class="jenis-layanan">{{ $antrian->jenis_layanan }}</div>

        <!-- Nomor Antrian -->
        <div class="nomor-antrian">{{ $antrian->no_antrian }}</div>

        <div class="divider-dashed"></div>

        <!-- Tanggal dan Waktu -->
        <div class="info-row">
            <div class="info-label">Tanggal:</div>
            <div class="info-value">{{ $antrian->tanggal->translatedFormat('l, j F Y') }}</div>
        </div>

        <div class="info-row">
            <div class="info-label">Waktu:</div>
            <div class="info-value">{{ $antrian->tanggal->format('H.i.s') }}</div>
        </div>

        <div class="divider-dashed"></div>

        <!-- Instruksi -->
        <div class="footer">
            Harap menunggu hingga nomor antrian Anda dipanggil.
        </div>

        <!-- Hanya tampil di browser, tidak saat print -->
        <div class="print-instruction">
            Tiket ini akan otomatis ter-cetak
        </div>
    </div>

    <script>
        // Auto print ketika halaman dimuat
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>
</body>
</html>
