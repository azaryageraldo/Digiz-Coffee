<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Pesanan #{{ $order->id }} - Digiz Coffee</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Courier New', monospace;
            padding: 20px;
            max-width: 800px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 14px;
        }

        .order-info {
            margin-bottom: 20px;
        }

        .order-info .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .order-info .row strong {
            font-weight: bold;
        }

        .table-number {
            text-align: center;
            font-size: 48px;
            font-weight: bold;
            padding: 20px;
            border: 3px solid #000;
            margin: 20px 0;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .items-table th {
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
            padding: 10px 5px;
            text-align: left;
            font-size: 14px;
        }

        .items-table td {
            padding: 10px 5px;
            border-bottom: 1px dashed #ccc;
            font-size: 14px;
        }

        .items-table .item-notes {
            font-size: 12px;
            font-style: italic;
            color: #666;
            padding-left: 20px;
        }

        .total-section {
            border-top: 2px solid #000;
            padding-top: 15px;
            margin-top: 20px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .total-row.grand-total {
            font-size: 18px;
            font-weight: bold;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 2px dashed #000;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px dashed #000;
            font-size: 12px;
        }

        @media print {
            body {
                padding: 0;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>DIGIZ COFFEE & EATERY</h1>
        <p>Pesanan Dapur</p>
    </div>

    <div class="order-info">
        <div class="row">
            <span><strong>ID Pesanan:</strong></span>
            <span>#{{ $order->id }}</span>
        </div>
        <div class="row">
            <span><strong>Tanggal:</strong></span>
            <span>{{ $order->created_at->format('d/m/Y H:i') }} WIB</span>
        </div>
        @if ($order->customer_name)
            <div class="row">
                <span><strong>Pelanggan:</strong></span>
                <span>{{ $order->customer_name }}</span>
            </div>
        @endif
        @if ($order->customer_phone)
            <div class="row">
                <span><strong>Telepon:</strong></span>
                <span>{{ $order->customer_phone }}</span>
            </div>
        @endif
    </div>

    <div class="table-number">
        MEJA {{ $order->table->table_number }}
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 50%;">Item</th>
                <th style="width: 15%; text-align: center;">Qty</th>
                <th style="width: 35%; text-align: right;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->orderItems as $item)
                <tr>
                    <td><strong>{{ $item->menu->name }}</strong></td>
                    <td style="text-align: center;">{{ $item->quantity }}</td>
                    <td style="text-align: right;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @if ($item->notes)
                    <tr>
                        <td colspan="3" class="item-notes">
                            * Catatan: {{ $item->notes }}
                        </td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>

    <div class="total-section">
        <div class="total-row">
            <span>Subtotal:</span>
            <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
        </div>
        @if ($order->tax > 0)
            <div class="total-row">
                <span>Pajak:</span>
                <span>Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
            </div>
        @endif
        <div class="total-row grand-total">
            <span>TOTAL:</span>
            <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
        </div>
    </div>

    @if ($order->notes)
        <div style="margin-top: 20px; padding: 15px; border: 1px solid #000;">
            <strong>Catatan Pesanan:</strong><br>
            {{ $order->notes }}
        </div>
    @endif

    <div class="footer">
        <p>Status Pembayaran: <strong>LUNAS</strong></p>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }} WIB</p>
        <p style="margin-top: 10px;">Terima Kasih!</p>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 30px;">
        <button onclick="window.print()"
            style="padding: 10px 30px; font-size: 16px; cursor: pointer; background-color: #3B2F2F; color: white; border: none; border-radius: 5px;">
            Cetak Pesanan
        </button>
        <button onclick="window.close()"
            style="padding: 10px 30px; font-size: 16px; cursor: pointer; background-color: #ccc; color: #000; border: none; border-radius: 5px; margin-left: 10px;">
            Tutup
        </button>
    </div>

    <script>
        // Auto print on load (optional - uncomment if needed)
        // window.onload = function() {
        //     window.print();
        // }
    </script>
</body>

</html>
