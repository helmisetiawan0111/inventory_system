<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ActivityLogReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $activityLogs;

    public function __construct($activityLogs)
    {
        $this->activityLogs = $activityLogs;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->activityLogs;
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'User',
            'Aksi',
            'Model',
            'Item',
            'Deskripsi'
        ];
    }

    public function map($log): array
    {
        return [
            $log->created_at->format('d/m/Y H:i'),
            $log->user->name,
            ucfirst($log->action),
            str_replace('App\\Models\\', '', $log->model),
            $log->item_name ?? '',
            $log->description
        ];
    }
}
