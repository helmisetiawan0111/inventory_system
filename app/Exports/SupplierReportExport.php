<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SupplierReportExport implements FromCollection, WithHeadings, WithMapping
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
            'Stok Sehat',
            'Stok Rendah',
            'Stok Habis'
        ];
    }

    public function map($supplier): array
    {
        return [
            $supplier['supplier']->name,
            $supplier['total_items'],
            $supplier['total_stock'],
            'Rp ' . number_format($supplier['total_value'], 0, ',', '.'),
            $supplier['healthy_items'],
            $supplier['low_stock_items'],
            $supplier['out_of_stock_items']
        ];
    }
}
