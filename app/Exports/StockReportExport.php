<?php

namespace App\Exports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StockReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $items;

    public function __construct($items)
    {
        $this->items = $items;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->items;
    }

    public function headings(): array
    {
        return [
            'Kode',
            'Nama Barang',
            'Kategori',
            'Supplier',
            'Stok Saat Ini',
            'Stok Minimum',
            'Lokasi',
            'Harga',
            'Total Nilai',
            'Status Stok'
        ];
    }

    public function map($item): array
    {
        return [
            $item->code,
            $item->name,
            $item->category->name ?? '',
            $item->supplier->name ?? '',
            $item->current_stock,
            $item->min_stock,
            $item->location ?? '',
            'Rp ' . number_format($item->price, 0, ',', '.'),
            'Rp ' . number_format($item->current_stock * $item->price, 0, ',', '.'),
            $item->getStockStatusAttribute()
        ];
    }
}
