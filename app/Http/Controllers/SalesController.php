<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SalesExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class SalesController extends Controller
{
    public function index()
    {
        // 1. Data Understanding (Handled in view explanation)
        
        // 2. Data Cleaning - Removed from automatic run to prevent overwriting
        // You can run this manually by visiting /clean-data or similar
        // $this->cleanData();

        // 3. Data Transformation & 4. Data Analysis
        
        // Total penjualan keseluruhan per produk
        $salesPerProduct = Sale::select('produk', DB::raw('SUM(total) as total_penjualan'))
            ->groupBy('produk')
            ->get();

        // Penjualan per produk berdasarkan tanggal waktu per minggu
        $weeklySalesPerProduct = Sale::select(
                'produk',
                DB::raw("DATE_FORMAT(tanggal, '%Y-%u') as week"),
                DB::raw('SUM(total) as total_penjualan')
            )
            ->groupBy('produk', 'week')
            ->orderBy('week')
            ->get();

        // Penjualan per kategori per bulannya
        $monthlySalesPerCategory = Sale::select(
                'kategori',
                DB::raw("DATE_FORMAT(tanggal, '%Y-%m') as month"),
                DB::raw('SUM(total) as total_penjualan')
            )
            ->groupBy('kategori', 'month')
            ->orderBy('month')
            ->get();

        // Tren penjualan berdasarkan waktu dengan jumlah nya
        $salesTrend = Sale::select(
                DB::raw("DATE(tanggal) as date"),
                DB::raw('SUM(total) as total_penjualan'),
                DB::raw('COUNT(*) as total_transaksi')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Data for Pie Chart (Category Distribution)
        $categoryDistribution = Sale::select('kategori', DB::raw('SUM(total) as total_penjualan'))
            ->groupBy('kategori')
            ->get();

        return view('dashboard', compact(
            'salesPerProduct',
            'weeklySalesPerProduct',
            'monthlySalesPerCategory',
            'salesTrend',
            'categoryDistribution'
        ));
    }

    public function cleanData()
    {
        $sales = Sale::all();

        foreach ($sales as $sale) {
            // Menangani data NULL - Jika produk atau kategori kosong, hapus record
            if (empty($sale->produk) || empty($sale->kategori) || $sale->produk == 'Unknown Product') {
                $sale->delete();
                continue;
            }

            $updated = false;

            // Memperbaiki format tanggal - ONLY if not already in Y-m-d format
            if (!preg_match('/^\d{4}-\d{2}-\d{2}/', $sale->tanggal)) {
                try {
                    $sale->tanggal = Carbon::parse($sale->tanggal)->toDateTimeString();
                    $updated = true;
                } catch (\Exception $e) {
                    // Jika gagal parsing dan tanggal kosong/invalid, hapus saja
                    $sale->delete();
                    continue;
                }
            }

            // Menyeragamkan penulisan teks
            $sale->produk = ucwords(strtolower($sale->produk));
            $sale->kategori = ucwords(strtolower($sale->kategori));
            
            // Memastikan nilai total sesuai
            $correctTotal = $sale->jumlah * $sale->harga;
            if ($sale->total != $correctTotal) {
                $sale->total = $correctTotal;
                $updated = true;
            }

            if ($updated) {
                $sale->save();
            }
        }
        return "Data cleaning completed (invalid records removed).";
    }

    public function exportExcel()
    {
        return Excel::download(new SalesExport, 'sales_report.xlsx');
    }

    public function exportPdf()
    {
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300);

        $sales = DB::table('sales')->get();
        $pdf = Pdf::loadView('exports.sales_pdf', compact('sales'))
                  ->setPaper('a4', 'landscape');
        
        return $pdf->download('sales_report.pdf');
    }
}
