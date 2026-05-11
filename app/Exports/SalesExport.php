<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SalesExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $data = DB::table('sales')->get();
        $total = $data->sum('total');

        $data->push([
            'id' => '',
            'tanggal' => '',
            'produk' => '',
            'kategori' => '',
            'jumlah' => '',
            'harga' => 'Grand Total',
            'total' => $total,
        ]);

        return $data;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Tanggal',
            'Produk',
            'Kategori',
            'Jumlah',
            'Harga',
            'Total'
        ];
    }
}
