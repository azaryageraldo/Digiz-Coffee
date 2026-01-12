<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Menu Terlaris</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #3B2F2F;
            padding-bottom: 15px;
        }

        .header h1 {
            color: #3B2F2F;
            margin: 0;
            font-size: 24px;
        }

        .header p {
            color: #666;
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background-color: #3B2F2F;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 11px;
        }

        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .rank {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .rank-1 {
            background: linear-gradient(135deg, #FFD700, #FFA500);
        }

        .rank-2 {
            background: linear-gradient(135deg, #C0C0C0, #A8A8A8);
        }

        .rank-3 {
            background: linear-gradient(135deg, #CD7F32, #B87333);
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            color: #999;
            font-size: 10px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>DIGIZ COFFEE & EATERY</h1>
        <p>Laporan Menu Terlaris</p>
        <p>Periode: {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }} -
            {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}</p>
        <p>Diurutkan berdasarkan: {{ $sortBy == 'revenue' ? 'Pendapatan' : 'Jumlah Terjual' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>Menu</th>
                <th>Kategori</th>
                <th>Qty Terjual</th>
                <th>Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($topMenus as $index => $data)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $data['menu']->name }}</td>
                    <td>{{ $data['menu']->category->name }}</td>
                    <td>{{ $data['total_quantity'] }}</td>
                    <td>Rp {{ number_format($data['total_revenue'], 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>

</html>
