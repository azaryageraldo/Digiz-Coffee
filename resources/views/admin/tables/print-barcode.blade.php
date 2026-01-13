<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Meja {{ $table->table_number }} - Digiz Coffee</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f5f5f5;
        }

        .qr-card {
            width: 400px;
            background: linear-gradient(135deg, #3E2723 0%, #2d2424 100%);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
        }

        .qr-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(244, 160, 36, 0.1) 0%, transparent 70%);
            pointer-events: none;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            position: relative;
            z-index: 1;
        }

        .logo-container {
            width: 80px;
            height: 80px;
            margin: 0 auto 15px;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid #F4A024;
            box-shadow: 0 4px 12px rgba(244, 160, 36, 0.3);
        }

        .logo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .brand-name {
            font-size: 24px;
            font-weight: bold;
            color: #F4A024;
            margin-bottom: 5px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .brand-tagline {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 300;
        }

        .table-section {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .table-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 8px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .table-number {
            font-size: 72px;
            font-weight: bold;
            color: #3E2723;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        .capacity-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #F4A024 0%, #d68a1a 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(244, 160, 36, 0.3);
        }

        .qr-wrapper {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 1;
        }

        .qr-wrapper svg {
            width: 100%;
            height: auto;
            display: block;
        }

        .scan-instruction {
            text-align: center;
            color: white;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .qr-id {
            text-align: center;
            font-family: 'Courier New', monospace;
            font-size: 11px;
            color: rgba(255, 255, 255, 0.6);
            padding: 8px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            position: relative;
            z-index: 1;
        }

        .decorative-corner {
            position: absolute;
            width: 40px;
            height: 40px;
            border: 3px solid #F4A024;
        }

        .corner-tl {
            top: 15px;
            left: 15px;
            border-right: none;
            border-bottom: none;
            border-radius: 8px 0 0 0;
        }

        .corner-tr {
            top: 15px;
            right: 15px;
            border-left: none;
            border-bottom: none;
            border-radius: 0 8px 0 0;
        }

        .corner-bl {
            bottom: 15px;
            left: 15px;
            border-right: none;
            border-top: none;
            border-radius: 0 0 0 8px;
        }

        .corner-br {
            bottom: 15px;
            right: 15px;
            border-left: none;
            border-top: none;
            border-radius: 0 0 8px 0;
        }

        @media print {
            body {
                padding: 0;
                background: white;
            }

            .no-print {
                display: none !important;
            }

            .qr-card {
                box-shadow: none;
                page-break-inside: avoid;
            }

            @page {
                size: A5;
                margin: 10mm;
            }
        }
    </style>
</head>

<body>
    <div class="qr-card">
        <div class="decorative-corner corner-tl"></div>
        <div class="decorative-corner corner-tr"></div>
        <div class="decorative-corner corner-bl"></div>
        <div class="decorative-corner corner-br"></div>

        <div class="header">
            <div class="logo-container">
                <img src="{{ asset('logo.jpg') }}" alt="Digiz Coffee Logo">
            </div>
            <div class="brand-name">DIGIZ COFFEE</div>
            <div class="brand-tagline">& Eatery</div>
        </div>

        <div class="table-section">
            <div class="table-label">Nomor Meja</div>
            <div class="table-number">{{ $table->table_number }}</div>
            <div class="capacity-badge">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                    </path>
                </svg>
                Kapasitas {{ $table->capacity }} Orang
            </div>
        </div>

        <div class="qr-wrapper">
            {!! $qrCodeSvg !!}
        </div>

        <div class="scan-instruction">
            📱 Scan QR Code untuk Memesan
        </div>

        <div class="qr-id">
            {{ $table->barcode }}
        </div>
    </div>

    <!-- Print Actions -->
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
                Cetak QR Code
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
