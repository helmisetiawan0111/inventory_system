<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'PT. Elektronik Maju',
                'contact' => 'Budi Santoso',
                'address' => 'Jl. Sudirman No. 123, Jakarta Pusat',
                'phone' => '021-12345678',
                'email' => 'contact@elektronikmaju.com'
            ],
            [
                'name' => 'CV. Pakaian Nusantara',
                'contact' => 'Siti Aminah',
                'address' => 'Jl. Malioboro No. 45, Yogyakarta',
                'phone' => '0274-98765432',
                'email' => 'info@pakaiannusa.com'
            ],
            [
                'name' => 'UD. Makanan Sehat',
                'contact' => 'Ahmad Rahman',
                'address' => 'Jl. Pahlawan No. 67, Surabaya',
                'phone' => '031-87654321',
                'email' => 'sales@makanansehat.com'
            ],
            [
                'name' => 'PT. Kosmetik Cantik',
                'contact' => 'Maya Sari',
                'address' => 'Jl. Thamrin No. 89, Jakarta Selatan',
                'phone' => '021-56789012',
                'email' => 'maya@kosmetikcantik.com'
            ],
            [
                'name' => 'CV. Alat Olahraga Pro',
                'contact' => 'Rudi Hartono',
                'address' => 'Jl. Veteran No. 34, Bandung',
                'phone' => '022-34567890',
                'email' => 'rudi@alatolahraga.com'
            ]
        ];

        foreach ($suppliers as $supplier) {
            \App\Models\Supplier::create($supplier);
        }
    }
}
