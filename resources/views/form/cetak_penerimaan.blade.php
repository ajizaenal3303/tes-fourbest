<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kwitansi Pembayaran</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            margin: 5px 5px;
            padding: 10px;
            border: 1px dashed #555;
        }

        .header,
        .footer {
            text-align: center;
            margin-bottom: 15px;
        }

        .header h2 {
            margin: 0;
            font-size: 16px;
        }

        .content {
            line-height: 1.6;
        }

        .content table {
            width: 100%;
            border-collapse: collapse;
        }

        .content td {
            padding: 4px 0;
        }

        .signature {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }

        .signature .left,
        .signature .right {
            width: 45%;
            text-align: center;
        }

        .signature p {
            margin: 40px 0 0;
            border-top: 1px dashed #000;
            padding-top: 5px;
        }

        .amount-box {
            margin: 15px 0;
            padding: 10px;
            background: #f0f0f0;
            border: 1px solid #ccc;
            font-weight: bold;
            font-size: 14px;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>KLINIK HAYATUL BARAQAH</h2>
        <div>Jl. Kesehatan No. 123, Jakarta</div>
        <div>Telp: (021) 12345678</div>
    </div>

    <div class="content">
        <div class="line"></div>
        <table>
            <tr>
                <td>No. Kwitansi</td>
                <td>: {{ $penerimaan->nomor_penerimaan }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>: {{ $penerimaan->tanggal_penerimaan }}</td>
            </tr>
            <tr>
                <td>Telah terima dari</td>
                <td>: {{ $penerimaan->user_create }}</td>
            </tr>
            <tr>
                <td>Untuk pembayaran</td>
                <td>: {{ $penerimaan->catatan }}</td>
            </tr>
        </table>

        <div class="amount-box">
            Rp {{ number_format($penerimaan->nilai_penerimaan, 0, ',', '.') }}
        </div>
        <div><em>Terbilang: {{ $terbilang }}</em></div>

        <div class="signature">
            <div class="left"></div>
            <div class="right">
                <div>Yang Menerima</div>
                <p>{{ $penerimaan->user_create }}</p>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="line"></div>
        <small>Simpan kwitansi ini sebagai bukti pembayaran yang sah.</small>
    </div>
</body>


</html>