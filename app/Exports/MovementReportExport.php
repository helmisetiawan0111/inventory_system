<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MovementReportExport implements FromCollection, WithHeadings, WithMapping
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
            'Tipe',
            'Jumlah',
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
            $movement->type === 'in' ? 'Masuk' : 'Keluar',
            $movement->quantity,
            $movement->user->name,
            $movement->notes ?? ''
        ];
    }
}
