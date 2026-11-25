<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #000; }
        th, td { padding: 8px; text-align: left; }
        .summary { margin-top: 20px; }
    </style>
</head>
<body>

    <h2>Laporan Penjualan</h2>
    <p>
        Periode:
        {{ $start->format('d-m-Y') }}
        s/d
        {{ $end->format('d-m-Y') }}
    </p>

    <div class="summary">
        <p><strong>Total Transaksi:</strong> {{ $totalTransactions }}</p>
        <p><strong>Total Barang Terjual:</strong> {{ $totalItems }}</p>
        <p><strong>Omzet:</strong> Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        <p><strong>Modal:</strong> Rp {{ number_format($totalCost, 0, ',', '.') }}</p>
        <p><strong>Laba:</strong> Rp {{ number_format($totalProfit, 0, ',', '.') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Kasir</th>
                <th>Tanggal</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $sale)
            <tr>
                <td>{{ $sale->invoice }}</td>
                <td>{{ $sale->user->name ?? '-' }}</td>
                <td>{{ $sale->created_at->format('d-m-Y H:i') }}</td>
                <td>Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>