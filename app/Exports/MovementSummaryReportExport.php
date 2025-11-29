<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MovementSummaryReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $summary;

    public function __construct($summary)
    {
        $this->summary = $summary;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return collect($this->summary);
    }

    public function headings(): array
    {
        return [
            'Barang',
            'Kategori',
            'Supplier',
            'Stok Masuk',
            'Nilai Masuk',
            'Stok Keluar',
            'Nilai Keluar',
            'Netto Stok',
            'Netto Nilai'
        ];
    }

    public function map($item): array
    {
        return [
            $item['item']->name,
            $item['item']->category->name ?? '',
            $item['item']->supplier->name ?? '',
            $item['stock_in_quantity'],
            'Rp ' . number_format($item['stock_in_value'], 0, ',', '.'),
            $item['stock_out_quantity'],
            'Rp ' . number_format($item['stock_out_value'], 0, ',', '.'),
            $item['net_quantity'],
            'Rp ' . number_format($item['net_value'], 0, ',', '.')
        ];
    }
}
