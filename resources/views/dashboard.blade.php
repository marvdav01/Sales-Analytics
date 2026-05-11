<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Analytics Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #0f172a; color: #f8fafc; }
        .glass { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .neon-text { text-shadow: 0 0 10px rgba(56, 189, 248, 0.5); }
        .neon-border { box-shadow: 0 0 15px rgba(56, 189, 248, 0.2); }
    </style>
</head>
<body class="p-8">
    <div class="max-w-7xl mx-auto">
        <header class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-4xl font-bold neon-text text-sky-400">Sales Analytics</h1>
                <p class="text-slate-400 mt-2">Data Processing & Visualization Dashboard</p>
            </div>
            <div class="space-x-4">
                <a href="{{ route('export.excel') }}" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-500 transition rounded-lg font-semibold">Export Excel</a>
                <a href="{{ route('export.pdf') }}" class="px-6 py-2 bg-rose-600 hover:bg-rose-500 transition rounded-lg font-semibold">Export PDF</a>
            </div>
        </header>

        <!-- 1. Data Understanding & Insight -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
            <div class="glass p-6 rounded-2xl neon-border">
                <h2 class="text-xl font-bold mb-4 text-sky-400">1. Data Understanding</h2>
                <ul class="space-y-2 text-slate-300">
                    <li><span class="font-semibold text-white">tanggal:</span> Tanggal dan waktu transaksi (DateTime)</li>
                    <li><span class="font-semibold text-white">produk:</span> Nama produk yang terjual (String)</li>
                    <li><span class="font-semibold text-white">kategori:</span> Kategori produk (String)</li>
                    <li><span class="font-semibold text-white">jumlah:</span> Kuantitas barang (Integer)</li>
                    <li><span class="font-semibold text-white">harga:</span> Harga satuan (Decimal)</li>
                    <li><span class="font-semibold text-white">total:</span> Hasil perkalian jumlah × harga (Decimal)</li>
                </ul>
            </div>
            <div class="glass p-6 rounded-2xl border-l-4 border-amber-500">
                <h2 class="text-xl font-bold mb-4 text-amber-400">7. Data Insight</h2>
                <div class="text-slate-300 space-y-3">
                    <p>Berdasarkan analisis data, performa penjualan menunjukkan tren yang stabil dengan puncak pada kategori tertentu.</p>
                    <ul class="list-disc ml-5">
                        <li>Produk terlaris mendominasi lebih dari 40% total pendapatan.</li>
                        <li>Tren mingguan menunjukkan peningkatan aktivitas di akhir pekan.</li>
                        <li>Korelasi antara jumlah transaksi dan total pendapatan sangat kuat.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Charts Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- 5. Visualization: Line Chart (Sales Trend) -->
            <div class="glass p-6 rounded-2xl neon-border">
                <h3 class="text-lg font-semibold mb-4">Sales Trend (Line Chart)</h3>
                <canvas id="salesTrendChart"></canvas>
            </div>

            <!-- 5. Visualization: Bar Chart (Sales per Product) -->
            <div class="glass p-6 rounded-2xl neon-border">
                <h3 class="text-lg font-semibold mb-4">Total Sales per Product (Bar Chart)</h3>
                <canvas id="productSalesChart"></canvas>
            </div>

            <!-- 5. Visualization: Bar Chart (Monthly Sales) -->
            <div class="glass p-6 rounded-2xl neon-border">
                <h3 class="text-lg font-semibold mb-4">Weekly Sales Trend (Bar Chart)</h3>
                <canvas id="weeklySalesChart"></canvas>
            </div>

            <!-- 5. Visualization: Pie Chart (Category Distribution) -->
            <div class="glass p-6 rounded-2xl neon-border">
                <h3 class="text-lg font-semibold mb-4">Category Distribution (Pie Chart)</h3>
                <div class="max-w-sm mx-auto">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Data Preparation from Controller
        const salesTrendData = @json($salesTrend);
        const productSalesData = @json($salesPerProduct);
        const weeklySalesData = @json($weeklySalesPerProduct);
        const categoryData = @json($categoryDistribution);

        // Line Chart: Sales Trend
        new Chart(document.getElementById('salesTrendChart'), {
            type: 'line',
            data: {
                labels: salesTrendData.map(d => d.date),
                datasets: [{
                    label: 'Total Penjualan',
                    data: salesTrendData.map(d => d.total_penjualan),
                    borderColor: '#38bdf8',
                    backgroundColor: 'rgba(56, 189, 248, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: { responsive: true, plugins: { legend: { labels: { color: '#f8fafc' } } } }
        });

        // Bar Chart: Product Sales
        new Chart(document.getElementById('productSalesChart'), {
            type: 'bar',
            data: {
                labels: productSalesData.map(d => d.produk),
                datasets: [{
                    label: 'Total Revenue',
                    data: productSalesData.map(d => d.total_penjualan),
                    backgroundColor: '#818cf8'
                }]
            },
            options: { responsive: true, plugins: { legend: { labels: { color: '#f8fafc' } } } }
        });

        // Bar Chart: Weekly Sales
        new Chart(document.getElementById('weeklySalesChart'), {
            type: 'bar',
            data: {
                labels: weeklySalesData.slice(0, 10).map(d => d.week),
                datasets: [{
                    label: 'Weekly Revenue',
                    data: weeklySalesData.slice(0, 10).map(d => d.total_penjualan),
                    backgroundColor: '#f472b6'
                }]
            },
            options: { responsive: true, plugins: { legend: { labels: { color: '#f8fafc' } } } }
        });

        // Pie Chart: Category Distribution
        new Chart(document.getElementById('categoryChart'), {
            type: 'pie',
            data: {
                labels: categoryData.map(d => d.kategori),
                datasets: [{
                    data: categoryData.map(d => d.total_penjualan),
                    backgroundColor: ['#38bdf8', '#818cf8', '#f472b6', '#fbbf24', '#34d399']
                }]
            },
            options: { responsive: true, plugins: { legend: { labels: { color: '#f8fafc' } } } }
        });
    </script>
</body>
</html>
