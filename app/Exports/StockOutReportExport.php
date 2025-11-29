<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StockOutReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $movements;

    public function __construct($movements)
    {
        $this->movements = $movements;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->movements;
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Barang',
            'Kategori',
            'Supplier',
            'Jumlah',
            'Harga',
            'Total Nilai',
            'User',
            'Catatan'
        ];
    }

    public function map($movement): array
    {
        return [
            $movement->date,
            $movement->item->name,
            $movement->item->category->name ?? '',
            $movement->item->supplier->name ?? '',
            $movement->quantity,
            'Rp ' . number_format($movement->item->price, 0, ',', '.'),
            'Rp ' . number_format($movement->quantity * $movement->item->price, 0, ',', '.'),
            $movement->user->name,
            $movement->notes ?? ''
        ];
    }
}
