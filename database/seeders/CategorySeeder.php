<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Elektronik',
                'description' => 'Barang elektronik dan gadget'
            ],
            [
                'name' => 'Pakaian',
                'description' => 'Pakaian dan aksesoris'
            ],
            [
                'name' => 'Makanan & Minuman',
                'description' => 'Produk makanan dan minuman'
            ],
            [
                'name' => 'Peralatan Rumah Tangga',
                'description' => 'Peralatan untuk kebutuhan rumah tangga'
            ],
            [
                'name' => 'Kosmetik',
                'description' => 'Produk kecantikan dan perawatan'
            ],
            [
                'name' => 'Olahraga',
                'description' => 'Peralatan dan aksesoris olahraga'
            ],
            [
                'name' => 'Buku & Alat Tulis',
                'description' => 'Buku, alat tulis, dan stationery'
            ],
            [
                'name' => 'Mainan',
                'description' => 'Mainan anak-anak dan hobi'
            ]
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
