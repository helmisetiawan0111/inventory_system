<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SupplierPerformanceReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $suppliers;

    public function __construct($suppliers)
    {
        $this->suppliers = $suppliers;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return collect($this->suppliers);
    }

    public function headings(): array
    {
        return [
            'Supplier',
            'Total Barang',
            'Total Stok',
            'Total Nilai',
            'Stok Masuk',
            'Stok Keluar',
            'Nilai Masuk',
            'Nilai Keluar',
            'Turnover Rate (%)',
            'Skor Performa',
            'Grade'
        ];
    }

    public function map($supplier): array
    {
        return [
            $supplier['supplier']->name,
            $supplier['total_items'],
            $supplier['total_stock'],
            'Rp ' . number_format($supplier['total_value'], 0, ',', '.'),
            $supplier['stock_in_quantity'],
            $supplier['stock_out_quantity'],
            'Rp ' . number_format($supplier['stock_in_value'], 0, ',', '.'),
            'Rp ' . number_format($supplier['stock_out_value'], 0, ',', '.'),
            number_format($supplier['turnover_rate'], 2),
            $supplier['performance_score'],
            $supplier['performance_grade']
        ];
    }
}
