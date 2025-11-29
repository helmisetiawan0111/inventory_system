<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UserActivityReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $users;

    public function __construct($users)
    {
        $this->users = $users;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return collect($this->users);
    }

    public function headings(): array
    {
        return [
            'User',
            'Role',
            'Total Aktivitas',
            'Aktivitas Terakhir',
            'Status'
        ];
    }

    public function map($user): array
    {
        return [
            $user['user']->name,
            $user['user']->getRoleLabel(),
            $user['total_activities'],
            $user['last_activity'] ? $user['last_activity']->format('d/m/Y H:i') : 'Tidak ada',
            $user['total_activities'] > 0 ? 'Aktif' : 'Tidak Aktif'
        ];
    }
}
