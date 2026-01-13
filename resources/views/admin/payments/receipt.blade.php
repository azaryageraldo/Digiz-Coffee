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

        @page {
            size: A5;
            margin: 0;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #000;
            background: white;
        }

        .receipt {
            width: 148mm;
            min-height: 210mm;
            max-height: 210mm;
            margin: 0 auto;
            padding: 15mm;
            background: white;
        }

        /* Header */
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .header h1 {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .header .subtitle {
            font-size: 10px;
            color: #666;
        }

        /* Info Section */
        .info-section {
            margin-bottom: 12px;
            font-size: 11px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }

        .info-label {
            font-weight: bold;
        }

        /* Table Number */
        .table-number {
            text-align: center;
            font-size: 32px;
            font-weight: bold;
            padding: 12px;
            border: 3px solid #000;
            margin: 12px 0;
        }

        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0;
            font-size: 11px;
        }

        .items-table thead {
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
        }

        .items-table th {
            padding: 6px 4px;
            text-align: left;
            font-weight: bold;
        }

        .items-table td {
            padding: 6px 4px;
            border-bottom: 1px dashed #ccc;
        }

        .items-table .item-name {
            font-weight: bold;
        }

        .items-table .item-notes {
            font-size: 10px;
            font-style: italic;
            color: #666;
            padding-left: 15px;
        }

        /* Summary */
        .summary {
            border-top: 2px solid #000;
            padding-top: 8px;
            margin-top: 12px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 11px;
        }

        .summary-row.total {
            font-size: 16px;
            font-weight: bold;
            margin-top: 8px;
            padding-top: 8px;
            border-top: 2px dashed #000;
        }

        /* Payment Info */
        .payment-info {
            text-align: center;
            margin: 12px 0;
            padding: 8px;
            border: 1px solid #000;
            font-size: 11px;
        }

        .payment-info .method {
            font-size: 14px;
            font-weight: bold;
            margin: 4px 0;
        }

        .payment-info .status {
            display: inline-block;
            padding: 4px 12px;
            background: #000;
            color: white;
            font-weight: bold;
            margin-top: 4px;
        }

        /* Footer */
        .footer {
            text-align: center;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 2px dashed #000;
            font-size: 10px;
        }

        .footer .thank-you {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        /* Print Buttons */
        .print-buttons {
            text-align: center;
            margin-top: 20px;
        }

        .btn {
            padding: 10px 30px;
            margin: 0 5px;
            font-size: 14px;
            cursor: pointer;
            border: 2px solid #000;
            background: white;
            font-weight: bold;
        }

        .btn-primary {
            background: #000;
            color: white;
        }

        .btn:hover {
            opacity: 0.8;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
            }

            .receipt {
                width: 148mm;
                height: 210mm;
                margin: 0;
                padding: 15mm;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="receipt">
        <!-- Header -->
        <div class="header">
            <h1>DIGIZ COFFEE & EATERY</h1>
            <div class="subtitle">Nota Pembayaran</div>
        </div>

        <!-- Transaction Info -->
        <div class="info-section">
            <div class="info-row">
                <span class="info-label">No. Transaksi:</span>
                <span>{{ $payment->transaction_id ?? '#' . $payment->id }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">No. Pesanan:</span>
                <span>#{{ $payment->order->id }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal:</span>
                <span>{{ $payment->paid_at->format('d/m/Y H:i') }} WIB</span>
            </div>
            @if ($payment->order->customer_name)
                <div class="info-row">
                    <span class="info-label">Pelanggan:</span>
                    <span>{{ $payment->order->customer_name }}</span>
                </div>
            @endif
        </div>

        <!-- Table Number -->
        <div class="table-number">
            MEJA {{ $payment->order->table->table_number }}
        </div>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 50%;">Item</th>
                    <th style="width: 10%; text-align: center;">Qty</th>
                    <th style="width: 20%; text-align: right;">Harga</th>
                    <th style="width: 20%; text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($payment->order->orderItems as $item)
                    <tr>
                        <td class="item-name">{{ $item->menu->name }}</td>
                        <td style="text-align: center;">{{ $item->quantity }}</td>
                        <td style="text-align: right;">{{ number_format($item->price, 0, ',', '.') }}</td>
                        <td style="text-align: right;">
                            <strong>{{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                        </td>
                    </tr>
                    @if ($item->notes)
                        <tr>
                            <td colspan="4" class="item-notes">
                                Catatan: {{ $item->notes }}
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>

        <!-- Summary -->
        <div class="summary">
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
                <span>TOTAL:</span>
                <span>Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="payment-info">
            <div>Metode Pembayaran</div>
            <div class="method">{{ strtoupper($payment->payment_method) }}</div>
            @if ($payment->transaction_id)
                <div style="font-size: 9px; margin-top: 4px;">Ref: {{ $payment->transaction_id }}</div>
            @endif
            <div class="status">LUNAS</div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="thank-you">Terima Kasih!</div>
            <div>Selamat menikmati pesanan Anda</div>
            <div style="margin-top: 8px;">Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
        </div>
    </div>

    <!-- Print Buttons -->
    <div class="print-buttons no-print">
        <button onclick="window.print()" class="btn btn-primary">Cetak Nota</button>
        <button onclick="window.close()" class="btn">Tutup</button>
    </div>
</body>

</html>
