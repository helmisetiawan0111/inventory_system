<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CostAnalysisReportExport implements FromCollection, WithHeadings, WithMapping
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
        return collect($this->data['highCostItems']);
    }

    public function headings(): array
    {
        return [
            'Barang',
            'Kategori',
            'Supplier',
            'Biaya Pembawa',
            'Frekuensi Pergerakan'
        ];
    }

    public function map($item): array
    {
        return [
            $item['item']->name,
            $item['item']->category->name ?? '',
            $item['item']->supplier->name ?? '',
            'Rp ' . number_format($item['carrying_cost'], 0, ',', '.'),
            $item['movement_frequency']
        ];
    }
}
