<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Semua Barcode Meja - Digiz Coffee</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            padding: 20px;
            background-color: #fff;
        }

        .page-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #3B2F2F;
        }

        .page-header h1 {
            font-size: 28px;
            color: #3B2F2F;
            margin-bottom: 5px;
        }

        .page-header p {
            font-size: 14px;
            color: #666;
        }

        .barcode-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin-bottom: 30px;
        }

        .barcode-card {
            border: 2px solid #3B2F2F;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            page-break-inside: avoid;
            background-color: #fff;
        }

        .table-number {
            font-size: 60px;
            font-weight: bold;
            color: #F4A024;
            margin-bottom: 15px;
        }

        .barcode-wrapper {
            background-color: #fff;
            padding: 15px;
            border-radius: 5px;
            border: 1px dashed #e5e5e5;
            margin: 15px 0;
        }

        .barcode-wrapper svg {
            max-width: 100%;
            height: auto;
        }

        .table-id {
            font-family: 'Courier New', monospace;
            font-size: 11px;
            color: #666;
            margin-top: 10px;
            padding: 8px;
            background-color: #fafafa;
            border-radius: 5px;
        }

        .capacity {
            font-size: 14px;
            color: #3B2F2F;
            margin-top: 10px;
            padding: 8px;
            background-color: #FAF8F5;
            border-radius: 5px;
        }

        @media print {
            body {
                padding: 10px;
            }

            .no-print {
                display: none;
            }

            .barcode-grid {
                gap: 20px;
            }

            .barcode-card {
                border: 2px solid #3B2F2F;
            }

            @page {
                size: A4;
                margin: 15mm;
            }
        }
    </style>
</head>

<body>
    <div class="page-header">
        <h1>DIGIZ COFFEE & EATERY</h1>
        <p>Barcode Semua Meja</p>
    </div>

    <div class="barcode-grid">
        @foreach ($tables as $table)
            <div class="barcode-card">
                <div class="table-number">
                    {{ $table->table_number }}
                </div>

                <div class="barcode-wrapper">
                    {!! $barcodes[$table->id] !!}
                </div>

                <div class="table-id">
                    {{ $table->barcode }}
                </div>

                <div class="capacity">
                    <strong>Kapasitas:</strong> {{ $table->capacity }} Orang
                </div>
            </div>
        @endforeach
    </div>

    <div class="no-print" style="text-align: center; margin-top: 30px; padding: 20px;">
        <button onclick="window.print()"
            style="padding: 12px 40px; font-size: 16px; cursor: pointer; background-color: #F4A024; color: white; border: none; border-radius: 8px; font-weight: bold; margin-right: 10px;">
            Cetak Semua
        </button>
        <button onclick="window.close()"
            style="padding: 12px 40px; font-size: 16px; cursor: pointer; background-color: #ccc; color: #000; border: none; border-radius: 8px; font-weight: bold;">
            Tutup
        </button>
    </div>
</body>

</html>
