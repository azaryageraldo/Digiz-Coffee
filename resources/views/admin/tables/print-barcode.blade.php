<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barcode Meja {{ $table->table_number }} - Digiz Coffee</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #fff;
        }

        .barcode-container {
            text-align: center;
            border: 3px solid #3B2F2F;
            padding: 40px;
            border-radius: 15px;
            max-width: 600px;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 32px;
            color: #3B2F2F;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 16px;
            color: #666;
        }

        .table-number {
            font-size: 120px;
            font-weight: bold;
            color: #F4A024;
            margin: 20px 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        .barcode-wrapper {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            margin: 30px 0;
            border: 2px dashed #e5e5e5;
        }

        .barcode-wrapper svg {
            max-width: 100%;
            height: auto;
        }

        .table-id {
            font-family: 'Courier New', monospace;
            font-size: 14px;
            color: #666;
            margin-top: 20px;
            padding: 10px;
            background-color: #fafafa;
            border-radius: 5px;
        }

        .capacity-info {
            font-size: 18px;
            color: #3B2F2F;
            margin-top: 20px;
            padding: 15px;
            background-color: #FAF8F5;
            border-radius: 10px;
        }

        .footer {
            margin-top: 30px;
            font-size: 14px;
            color: #999;
        }

        @media print {
            body {
                padding: 0;
            }

            .no-print {
                display: none;
            }

            .barcode-container {
                border: 2px solid #3B2F2F;
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>
    <div class="barcode-container">
        <div class="header">
            <h1>DIGIZ COFFEE & EATERY</h1>
            <p>Table Barcode</p>
        </div>

        <div class="table-number">
            {{ $table->table_number }}
        </div>

        <div class="barcode-wrapper">
            {!! $barcodeSvg !!}
        </div>

        <div class="table-id">
            {{ $table->barcode }}
        </div>

        <div class="capacity-info">
            <strong>Kapasitas:</strong> {{ $table->capacity }} Orang
        </div>

        <div class="footer">
            Scan barcode untuk memesan
        </div>
    </div>

    <!-- Print Actions - Fixed Bottom -->
    <div class="no-print"
        style="position: fixed; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(255,255,255,1) 0%, rgba(255,255,255,0.95) 80%, rgba(255,255,255,0) 100%); padding: 30px 20px 20px; text-align: center;">
        <div style="max-width: 600px; margin: 0 auto; display: flex; gap: 15px; justify-content: center;">
            <button onclick="window.print()"
                style="flex: 1; max-width: 250px; padding: 14px 32px; font-size: 16px; cursor: pointer; background: linear-gradient(135deg, #F4A024 0%, #d68a1a 100%); color: white; border: none; border-radius: 12px; font-weight: bold; box-shadow: 0 4px 12px rgba(244, 160, 36, 0.3); transition: all 0.3s ease;"
                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(244, 160, 36, 0.4)';"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(244, 160, 36, 0.3)';">
                <svg style="width: 20px; height: 20px; display: inline-block; vertical-align: middle; margin-right: 8px;"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                    </path>
                </svg>
                Cetak Barcode
            </button>
            <button onclick="window.close()"
                style="flex: 1; max-width: 250px; padding: 14px 32px; font-size: 16px; cursor: pointer; background-color: #f5f5f5; color: #3B2F2F; border: 2px solid #e5e5e5; border-radius: 12px; font-weight: bold; transition: all 0.3s ease;"
                onmouseover="this.style.backgroundColor='#e5e5e5'; this.style.transform='translateY(-2px)';"
                onmouseout="this.style.backgroundColor='#f5f5f5'; this.style.transform='translateY(0)';">
                <svg style="width: 20px; height: 20px; display: inline-block; vertical-align: middle; margin-right: 8px;"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
                Tutup
            </button>
        </div>
    </div>
</body>

</html>
