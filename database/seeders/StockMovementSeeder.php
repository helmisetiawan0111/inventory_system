<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class StockMovementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stockMovements = [];

        // Generate stock movements for each item based on their current stock
        $items = [
            1 => ['current_stock' => 25, 'name' => 'Smartphone Samsung Galaxy A54'],
            2 => ['current_stock' => 8, 'name' => 'Laptop ASUS Vivobook'],
            3 => ['current_stock' => 12, 'name' => 'Headphone Sony WH-1000XM4'],
            4 => ['current_stock' => 45, 'name' => 'Kaos Polos Cotton Combed'],
            5 => ['current_stock' => 15, 'name' => 'Celana Jeans Levi\'s'],
            6 => ['current_stock' => 35, 'name' => 'Indomie Goreng Original'],
            7 => ['current_stock' => 28, 'name' => 'Teh Botol Sosro'],
            8 => ['current_stock' => 22, 'name' => 'Lipstik Maybelline'],
            9 => ['current_stock' => 18, 'name' => 'Masker Wajah Innisfree'],
            10 => ['current_stock' => 12, 'name' => 'Sepatu Running Nike Air Zoom'],
            11 => ['current_stock' => 7, 'name' => 'Bola Basket Spalding'],
            12 => ['current_stock' => 45, 'name' => 'Buku Tulis Sidu'],
            13 => ['current_stock' => 32, 'name' => 'Pulpen Standard AE7'],
        ];

        $users = [1, 2, 4]; // Admin Gudang users (Super Admin, Admin Gudang Utama, Admin Gudang Cabang)

        foreach ($items as $itemId => $item) {
            $remainingStock = $item['current_stock'];
            $movements = [];

            // Create initial stock in (usually larger quantities)
            $initialStockIn = rand(15, max(20, $remainingStock - 5));
            if ($initialStockIn > $remainingStock) {
                $initialStockIn = $remainingStock;
            }

            $movements[] = [
                'item_id' => $itemId,
                'type' => 'in',
                'quantity' => $initialStockIn,
                'date' => Carbon::now()->subDays(rand(30, 90))->toDateString(),
                'notes' => 'Stok awal dari supplier',
                'user_id' => $users[array_rand($users)],
                'created_at' => Carbon::now()->subDays(rand(30, 90)),
            ];

            $remainingStock -= $initialStockIn;

            // Add more stock in movements if needed
            while ($remainingStock > 0) {
                $additionalStock = rand(1, min(10, $remainingStock));
                $movements[] = [
                    'item_id' => $itemId,
                    'type' => 'in',
                    'quantity' => $additionalStock,
                    'date' => Carbon::now()->subDays(rand(1, 30))->toDateString(),
                    'notes' => 'Restock rutin',
                    'user_id' => $users[array_rand($users)],
                    'created_at' => Carbon::now()->subDays(rand(1, 30)),
                ];
                $remainingStock -= $additionalStock;
            }

            // Add some stock out movements (sales/usage)
            $outMovements = rand(2, 5);
            for ($i = 0; $i < $outMovements; $i++) {
                $quantity = rand(1, 3);
                $movements[] = [
                    'item_id' => $itemId,
                    'type' => 'out',
                    'quantity' => $quantity,
                    'date' => Carbon::now()->subDays(rand(1, 15))->toDateString(),
                    'notes' => 'Penjualan retail',
                    'user_id' => rand(1, 5), // Any user can do stock out
                    'created_at' => Carbon::now()->subDays(rand(1, 15)),
                ];
            }

            $stockMovements = array_merge($stockMovements, $movements);
        }

        // Sort movements by date
        usort($stockMovements, function($a, $b) {
            return strtotime($a['created_at']) - strtotime($b['created_at']);
        });

        // Insert all movements
        foreach ($stockMovements as $movement) {
            \App\Models\StockMovement::create($movement);
        }

        // Update item current_stock based on movements
        foreach ($items as $itemId => $item) {
            $totalIn = \App\Models\StockMovement::where('item_id', $itemId)->where('type', 'in')->sum('quantity');
            $totalOut = \App\Models\StockMovement::where('item_id', $itemId)->where('type', 'out')->sum('quantity');
            $calculatedStock = $totalIn - $totalOut;

            \App\Models\Item::where('id', $itemId)->update(['current_stock' => $calculatedStock]);
        }
    }
}
