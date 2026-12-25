<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: monospace, sans-serif; max-width: 720px; margin: 24px auto; color: #111; }
        .header { display: flex; justify-content: space-between; border-bottom: 1px dashed #999; padding-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin: 16px 0; }
        th, td { text-align: left; padding: 6px 4px; border-bottom: 1px solid #eee; }
        .right { text-align: right; }
        .totals { margin-top: 12px; text-align: right; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 12px;">
        <button onclick="window.print()">Cetak Invoice</button>
    </div>
    <div class="header">
        <div>
            <strong>GLORYMART SUPERMARKET</strong><br>
            Invoice: {{ $invoice->invoice_number }}<br>
            Tanggal: {{ $invoice->invoice_date }}
        </div>
        <div class="right">
            Pelanggan: {{ $invoice->customer?->name ?? 'Pelanggan Umum' }}<br>
            Status: {{ strtoupper($invoice->payment_status) }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th class="right">Qty</th>
                <th class="right">Harga</th>
                <th class="right">Diskon</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->salesOrder?->items ?? [] as $item)
                <tr>
                    <td>{{ $item->product?->name ?? '-' }}</td>
                    <td class="right">{{ $item->qty }}</td>
                    <td class="right">{{ number_format((float) $item->unit_price, 0, ',', '.') }}</td>
                    <td class="right">{{ number_format((float) $item->discount_percent, 0) }}%</td>
                    <td class="right">{{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div>Pajak: Rp {{ number_format((float) ($invoice->salesOrder?->tax_amount ?? 0), 0, ',', '.') }}</div>
        <div><strong>Total: Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}</strong></div>
    </div>
</body>
</html>
