<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CategoryReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $categories;

    public function __construct($categories)
    {
        $this->categories = $categories;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return collect($this->categories);
    }

    public function headings(): array
    {
        return [
            'Kategori',
            'Total Barang',
            'Total Stok',
            'Total Nilai',
            'Stok Sehat',
            'Stok Rendah',
            'Stok Habis',
            'Status'
        ];
    }

    public function map($category): array
    {
        $status = 'Sehat';
        if ($category['out_of_stock_items'] > 0) {
            $status = 'Kritis';
        } elseif ($category['low_stock_items'] > 0) {
            $status = 'Perhatian';
        }

        return [
            $category['category']->name,
            $category['total_items'],
            $category['total_stock'],
            'Rp ' . number_format($category['total_value'], 0, ',', '.'),
            $category['healthy_items'],
            $category['low_stock_items'],
            $category['out_of_stock_items'],
            $status
        ];
    }
}
