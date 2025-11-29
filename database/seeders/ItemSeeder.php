<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            // Elektronik
            [
                'name' => 'Smartphone Samsung Galaxy A54',
                'code' => 'ITM000001',
                'category_id' => 1,
                'supplier_id' => 1,
                'unit' => 'Unit',
                'location' => 'Rak A1',
                'min_stock' => 5,
                'current_stock' => 25,
                'price' => 4500000,
                'description' => 'Smartphone Android dengan kamera 50MP'
            ],
            [
                'name' => 'Laptop ASUS Vivobook',
                'code' => 'ITM000002',
                'category_id' => 1,
                'supplier_id' => 1,
                'unit' => 'Unit',
                'location' => 'Rak A2',
                'min_stock' => 3,
                'current_stock' => 8,
                'price' => 8500000,
                'description' => 'Laptop untuk kebutuhan sehari-hari'
            ],
            [
                'name' => 'Headphone Sony WH-1000XM4',
                'code' => 'ITM000003',
                'category_id' => 1,
                'supplier_id' => 1,
                'unit' => 'Unit',
                'location' => 'Rak A3',
                'min_stock' => 5,
                'current_stock' => 12,
                'price' => 3200000,
                'description' => 'Headphone wireless dengan noise cancelling'
            ],

            // Pakaian
            [
                'name' => 'Kaos Polos Cotton Combed',
                'code' => 'ITM000004',
                'category_id' => 2,
                'supplier_id' => 2,
                'unit' => 'Pcs',
                'location' => 'Rak B1',
                'min_stock' => 20,
                'current_stock' => 45,
                'price' => 75000,
                'description' => 'Kaos polos berkualitas tinggi'
            ],
            [
                'name' => 'Celana Jeans Levi\'s',
                'code' => 'ITM000005',
                'category_id' => 2,
                'supplier_id' => 2,
                'unit' => 'Pcs',
                'location' => 'Rak B2',
                'min_stock' => 10,
                'current_stock' => 15,
                'price' => 450000,
                'description' => 'Celana jeans original Levi\'s'
            ],

            // Makanan & Minuman
            [
                'name' => 'Indomie Goreng Original',
                'code' => 'ITM000006',
                'category_id' => 3,
                'supplier_id' => 3,
                'unit' => 'Dus',
                'location' => 'Rak C1',
                'min_stock' => 10,
                'current_stock' => 35,
                'price' => 125000,
                'description' => 'Mie instan terenak di Indonesia (40 pcs/dus)'
            ],
            [
                'name' => 'Teh Botol Sosro',
                'code' => 'ITM000007',
                'category_id' => 3,
                'supplier_id' => 3,
                'unit' => 'Karton',
                'location' => 'Rak C2',
                'min_stock' => 15,
                'current_stock' => 28,
                'price' => 180000,
                'description' => 'Minuman teh dalam kemasan (24 botol/karton)'
            ],

            // Kosmetik
            [
                'name' => 'Lipstik Maybelline',
                'code' => 'ITM000008',
                'category_id' => 5,
                'supplier_id' => 4,
                'unit' => 'Pcs',
                'location' => 'Rak E1',
                'min_stock' => 8,
                'current_stock' => 22,
                'price' => 85000,
                'description' => 'Lipstik matte dengan berbagai shade'
            ],
            [
                'name' => 'Masker Wajah Innisfree',
                'code' => 'ITM000009',
                'category_id' => 5,
                'supplier_id' => 4,
                'unit' => 'Pack',
                'location' => 'Rak E2',
                'min_stock' => 12,
                'current_stock' => 18,
                'price' => 125000,
                'description' => 'Sheet mask untuk perawatan wajah (5 pcs/pack)'
            ],

            // Olahraga
            [
                'name' => 'Sepatu Running Nike Air Zoom',
                'code' => 'ITM000010',
                'category_id' => 6,
                'supplier_id' => 5,
                'unit' => 'Pcs',
                'location' => 'Rak F1',
                'min_stock' => 5,
                'current_stock' => 12,
                'price' => 1200000,
                'description' => 'Sepatu running dengan teknologi Air Zoom'
            ],
            [
                'name' => 'Bola Basket Spalding',
                'code' => 'ITM000011',
                'category_id' => 6,
                'supplier_id' => 5,
                'unit' => 'Pcs',
                'location' => 'Rak F2',
                'min_stock' => 3,
                'current_stock' => 7,
                'price' => 350000,
                'description' => 'Bola basket profesional ukuran 7'
            ],

            // Buku & Alat Tulis
            [
                'name' => 'Buku Tulis Sidu',
                'code' => 'ITM000012',
                'category_id' => 7,
                'supplier_id' => null,
                'unit' => 'Pack',
                'location' => 'Rak G1',
                'min_stock' => 20,
                'current_stock' => 45,
                'price' => 45000,
                'description' => 'Buku tulis 40 lembar (12 pcs/pack)'
            ],
            [
                'name' => 'Pulpen Standard AE7',
                'code' => 'ITM000013',
                'category_id' => 7,
                'supplier_id' => null,
                'unit' => 'Pack',
                'location' => 'Rak G2',
                'min_stock' => 15,
                'current_stock' => 32,
                'price' => 25000,
                'description' => 'Pulpen gel ink (12 pcs/pack)'
            ]
        ];

        foreach ($items as $item) {
            \App\Models\Item::create($item);
        }
    }
}
