<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk Invoice #{{ $invoice->number }}</title>
    <style>
        body {
            font-family: monospace;
            font-size: 12px;
            width: 250px;
            /* approx 58mm */
            margin: auto;
            background: white;
            padding: 10px;
        }

        .center {
            text-align: center;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 6px 0;
        }

        .text-right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .footer {
            margin-top: 20px;
        }

        @media print {
            body {
                width: 58mm;
                margin: 0;
                padding: 0;
            }
        }
    </style>
</head>

<body>
    <div class="center bold">KLINIK HAYATUL BARKAH</div>
    <div class="center">Jl. Kesehatan No. 123</div>
    <div class="center">Telp: (021) 1234567</div>
    <div class="line"></div>

    <div>No: {{ $invoice->number }}</div>
    <div>Tanggal: {{ $invoice->date }}</div>
    <div>Pasien: {{ $invoice->patient->nama }}</div>
    <div>No. RM: {{ $invoice->patient->kode_pasien }}</div>
    <div class="line"></div>

    {{-- Items --}}
    @foreach ($invoice->items as $item)
        <div>
            {{ $item['description'] }}
            <div class="text-right">{{ $item['quantity'] }} x {{ number_format($item['price'], 0, ',', '.') }}</div>
            <div class="text-right">Rp {{ number_format($item['total'], 0, ',', '.') }}</div>
        </div>
    @endforeach

    <div class="line"></div>

    <div class="text-right">Subtotal: Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</div>
    <div class="text-right">Diskon: Rp {{ number_format($invoice->discount_amount, 0, ',', '.') }}</div>
    <div class="bold text-right">Total: Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</div>

    <div class="line"></div>

    <div class="center footer">
        <p>*** Terima kasih atas kunjungan Anda ***</p>
        <p>Semoga lekas sembuh</p>
        <p>Simpan struk ini sebagai bukti pembayaran</p>
    </div>

</body>

</html>
