<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InventoryValueReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return collect($this->data['topItemsByValue']);
    }

    public function headings(): array
    {
        return [
            'Barang',
            'Kategori',
            'Supplier',
            'Stok',
            'Harga',
            'Total Nilai'
        ];
    }

    public function map($item): array
    {
        return [
            $item['item']->name,
            $item['item']->category->name ?? '',
            $item['item']->supplier->name ?? '',
            $item['item']->current_stock,
            'Rp ' . number_format($item['item']->price, 0, ',', '.'),
            'Rp ' . number_format($item['total_value'], 0, ',', '.')
        ];
    }
}
