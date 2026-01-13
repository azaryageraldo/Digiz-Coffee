<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Semua QR Code Meja - Digiz Coffee</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            padding: 15px;
            background-color: #f5f5f5;
        }

        .page-header {
            text-align: center;
            margin-bottom: 20px;
            padding: 20px;
            background: linear-gradient(135deg, #3E2723 0%, #2d2424 100%);
            border-radius: 15px;
            color: white;
        }

        .page-header h1 {
            font-size: 28px;
            margin-bottom: 5px;
        }

        .page-header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .qr-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .qr-card {
            background: linear-gradient(135deg, #3E2723 0%, #2d2424 100%);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            page-break-inside: avoid;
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
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }

        .logo-container {
            width: 50px;
            height: 50px;
            margin: 0 auto 10px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid #F4A024;
            box-shadow: 0 2px 8px rgba(244, 160, 36, 0.3);
        }

        .logo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .brand-name {
            font-size: 16px;
            font-weight: bold;
            color: #F4A024;
            margin-bottom: 3px;
        }

        .brand-tagline {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.8);
        }

        .table-section {
            background: white;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 12px;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .table-label {
            font-size: 11px;
            color: #666;
            margin-bottom: 5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table-number {
            font-size: 48px;
            font-weight: bold;
            color: #3E2723;
            margin-bottom: 10px;
        }

        .capacity-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: linear-gradient(135deg, #F4A024 0%, #d68a1a 100%);
            color: white;
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 600;
        }

        .qr-wrapper {
            background: white;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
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
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }

        .qr-id {
            text-align: center;
            font-family: 'Courier New', monospace;
            font-size: 9px;
            color: rgba(255, 255, 255, 0.6);
            padding: 6px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 6px;
            position: relative;
            z-index: 1;
        }

        .decorative-corner {
            position: absolute;
            width: 25px;
            height: 25px;
            border: 2px solid #F4A024;
        }

        .corner-tl {
            top: 10px;
            left: 10px;
            border-right: none;
            border-bottom: none;
            border-radius: 6px 0 0 0;
        }

        .corner-tr {
            top: 10px;
            right: 10px;
            border-left: none;
            border-bottom: none;
            border-radius: 0 6px 0 0;
        }

        .corner-bl {
            bottom: 10px;
            left: 10px;
            border-right: none;
            border-top: none;
            border-radius: 0 0 0 6px;
        }

        .corner-br {
            bottom: 10px;
            right: 10px;
            border-left: none;
            border-top: none;
            border-radius: 0 0 6px 0;
        }

        @media print {
            body {
                padding: 5px;
                background: white;
            }

            .no-print {
                display: none !important;
            }

            .page-header {
                background: linear-gradient(135deg, #3E2723 0%, #2d2424 100%);
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .qr-card {
                background: linear-gradient(135deg, #3E2723 0%, #2d2424 100%);
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                box-shadow: none;
            }

            .qr-grid {
                gap: 15px;
            }

            @page {
                size: A4;
                margin: 10mm;
            }
        }
    </style>
</head>

<body>
    <div class="page-header no-print">
        <h1>DIGIZ COFFEE & EATERY</h1>
        <p>QR Code Semua Meja</p>
    </div>

    <div class="qr-grid">
        @foreach ($tables as $table)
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
                        <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                        {{ $table->capacity }} Orang
                    </div>
                </div>

                <div class="qr-wrapper">
                    {!! $qrCodes[$table->id] !!}
                </div>

                <div class="scan-instruction">
                    📱 Scan QR Code untuk Memesan
                </div>

                <div class="qr-id">
                    {{ $table->barcode }}
                </div>
            </div>
        @endforeach
    </div>

    <div class="no-print" style="text-align: center; margin-top: 30px; padding: 20px;">
        <button onclick="window.print()"
            style="padding: 14px 40px; font-size: 16px; cursor: pointer; background: linear-gradient(135deg, #F4A024 0%, #d68a1a 100%); color: white; border: none; border-radius: 12px; font-weight: bold; margin-right: 15px; box-shadow: 0 4px 12px rgba(244, 160, 36, 0.3); transition: all 0.3s ease;"
            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(244, 160, 36, 0.4)';"
            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(244, 160, 36, 0.3)';">
            <svg style="width: 18px; height: 18px; display: inline-block; vertical-align: middle; margin-right: 8px;"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                </path>
            </svg>
            Cetak Semua QR Code
        </button>
        <button onclick="window.close()"
            style="padding: 14px 40px; font-size: 16px; cursor: pointer; background-color: #f5f5f5; color: #3B2F2F; border: 2px solid #e5e5e5; border-radius: 12px; font-weight: bold; transition: all 0.3s ease;"
            onmouseover="this.style.backgroundColor='#e5e5e5'; this.style.transform='translateY(-2px)';"
            onmouseout="this.style.backgroundColor='#f5f5f5'; this.style.transform='translateY(0)';">
            <svg style="width: 18px; height: 18px; display: inline-block; vertical-align: middle; margin-right: 8px;"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                </path>
            </svg>
            Tutup
        </button>
    </div>
</body>

</html>
