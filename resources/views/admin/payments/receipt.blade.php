<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Pembayaran - Digiz Coffee</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            padding: 20px;
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
        }

        .receipt-container {
            border: 2px solid #3B2F2F;
            padding: 30px;
            border-radius: 10px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #F4A024;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 32px;
            color: #3B2F2F;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 14px;
            color: #666;
        }

        .transaction-info {
            background-color: #FAF8F5;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .transaction-info .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .transaction-info .row strong {
            color: #3B2F2F;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            background-color: #4CAF50;
            color: white;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .items-section {
            margin: 25px 0;
        }

        .items-section h3 {
            color: #3B2F2F;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .items-table thead {
            background-color: #3B2F2F;
            color: white;
        }

        .items-table th {
            padding: 12px;
            text-align: left;
            font-size: 14px;
        }

        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #e5e5e5;
            font-size: 14px;
        }

        .items-table tbody tr:hover {
            background-color: #FAF8F5;
        }

        .summary-section {
            background-color: #FAF8F5;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 15px;
        }

        .summary-row.total {
            border-top: 2px solid #3B2F2F;
            padding-top: 15px;
            margin-top: 15px;
            font-size: 20px;
            font-weight: bold;
            color: #F4A024;
        }

        .payment-method {
            text-align: center;
            margin: 25px 0;
            padding: 15px;
            background-color: #fff3e0;
            border-radius: 8px;
        }

        .payment-method p {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }

        .payment-method strong {
            font-size: 18px;
            color: #e65100;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px dashed #3B2F2F;
        }

        .footer h2 {
            color: #F4A024;
            font-size: 24px;
            margin-bottom: 10px;
        }

        .footer p {
            font-size: 13px;
            color: #666;
            margin-bottom: 5px;
        }

        @media print {
            body {
                padding: 0;
            }

            .no-print {
                display: none;
            }

            .receipt-container {
                border: none;
                padding: 0;
            }
        }
    </style>
</head>

<body>
    <div class="receipt-container">
        <div class="header">
            <h1>DIGIZ COFFEE & EATERY</h1>
            <p>Nota Pembayaran</p>
        </div>

        <div class="transaction-info">
            <div class="row">
                <span><strong>ID Transaksi:</strong></span>
                <span>{{ $payment->transaction_id ?? '#' . $payment->id }}</span>
            </div>
            <div class="row">
                <span><strong>ID Pesanan:</strong></span>
                <span>#{{ $payment->order->id }}</span>
            </div>
            <div class="row">
                <span><strong>Nomor Meja:</strong></span>
                <span><strong style="color: #F4A024;">Meja {{ $payment->order->table->table_number }}</strong></span>
            </div>
            <div class="row">
                <span><strong>Tanggal & Waktu:</strong></span>
                <span>{{ $payment->paid_at->format('d F Y, H:i') }} WIB</span>
            </div>
            @if ($payment->order->customer_name)
                <div class="row">
                    <span><strong>Pelanggan:</strong></span>
                    <span>{{ $payment->order->customer_name }}</span>
                </div>
            @endif
            <div class="row">
                <span><strong>Status Pembayaran:</strong></span>
                <span class="status-badge">LUNAS</span>
            </div>
        </div>

        <div class="items-section">
            <h3>Detail Pesanan</h3>
            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width: 50%;">Item</th>
                        <th style="width: 15%; text-align: center;">Qty</th>
                        <th style="width: 20%; text-align: right;">Harga</th>
                        <th style="width: 25%; text-align: right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payment->order->orderItems as $item)
                        <tr>
                            <td><strong>{{ $item->menu->name }}</strong></td>
                            <td style="text-align: center;">{{ $item->quantity }}</td>
                            <td style="text-align: right;">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td style="text-align: right;"><strong>Rp
                                    {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                        </tr>
                        @if ($item->notes)
                            <tr>
                                <td colspan="4"
                                    style="padding-left: 30px; font-size: 12px; font-style: italic; color: #666;">
                                    Catatan: {{ $item->notes }}
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="summary-section">
            <div class="summary-row">
                <span>Subtotal:</span>
                <span>Rp {{ number_format($payment->order->subtotal, 0, ',', '.') }}</span>
            </div>
            @if ($payment->order->tax > 0)
                <div class="summary-row">
                    <span>Pajak:</span>
                    <span>Rp {{ number_format($payment->order->tax, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="summary-row total">
                <span>TOTAL DIBAYAR:</span>
                <span>Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="payment-method">
            <p>Metode Pembayaran</p>
            <strong>{{ strtoupper($payment->payment_method) }}</strong>
            @if ($payment->transaction_id)
                <p style="margin-top: 10px; font-size: 12px;">Ref: {{ $payment->transaction_id }}</p>
            @endif
        </div>

        <div class="footer">
            <h2>Terima Kasih!</h2>
            <p>Kami senang melayani Anda</p>
            <p style="margin-top: 15px; font-size: 11px;">Dicetak pada: {{ now()->format('d/m/Y H:i:s') }} WIB</p>
        </div>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 30px;">
        <button onclick="window.print()"
            style="padding: 12px 40px; font-size: 16px; cursor: pointer; background-color: #F4A024; color: white; border: none; border-radius: 8px; font-weight: bold; margin-right: 10px;">
            Cetak Nota
        </button>
        <button onclick="window.close()"
            style="padding: 12px 40px; font-size: 16px; cursor: pointer; background-color: #ccc; color: #000; border: none; border-radius: 8px; font-weight: bold;">
            Tutup
        </button>
    </div>
</body>

</html>
