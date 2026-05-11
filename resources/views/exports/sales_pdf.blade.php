<!DOCTYPE html>
<html>
<head>
    <title>Sales Report</title>
    <style>
        @page { margin: 25px; }
        body { font-family: sans-serif; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; table-layout: fixed; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; word-wrap: break-word; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .header { width: 100%; text-align: center; margin-bottom: 20px; }
        .footer { position: fixed; bottom: 0px; left: 0px; right: 0px; height: 20px; text-align: center; font-size: 9px; }
        .pagenum:before { content: counter(page); }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Penjualan</h1>
        <p>Dicetak pada: {{ now()->format('d M Y H:i:s') }}</p>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Tanggal</th>
            <th>Produk</th>
            <th>Kategori</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Total</th>
        </tr>
        <tbody>
            @foreach($sales as $sale)
            <tr>
                <td>{{ $sale->id }}</td>
                <td>{{ $sale->tanggal }}</td>
                <td>{{ $sale->produk }}</td>
                <td>{{ $sale->kategori }}</td>
                <td>{{ $sale->jumlah }}</td>
                <td>{{ $sale->harga }}</td>
                <td>{{ $sale->total }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #f2f2f2; font-weight: bold;">
                <td colspan="6" style="text-align: right;">Grand Total</td>
                <td>{{ $sales->sum('total') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Halaman <span class="pagenum"></span>
    </div>
</body>
</html>
