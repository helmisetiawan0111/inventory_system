<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ActivityLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $activityLogs = [];

        // Get all stock movements and create activity logs for them
        $stockMovements = \App\Models\StockMovement::with(['item', 'user'])->get();

        foreach ($stockMovements as $movement) {
            $action = $movement->type === 'in' ? 'stock_in' : 'stock_out';
            $description = ($movement->type === 'in' ? 'Stok masuk' : 'Stok keluar') .
                          ': ' . $movement->item->name . ' (' . $movement->quantity . ' ' . $movement->item->unit . ')';

            $activityLogs[] = [
                'user_id' => $movement->user_id,
                'action' => $action,
                'model' => 'StockMovement',
                'model_id' => $movement->id,
                'description' => $description,
                'created_at' => $movement->created_at,
            ];
        }

        // Add some login/logout activities
        $users = [1, 2, 3, 4, 5]; // All users
        for ($i = 0; $i < 20; $i++) {
            $userId = $users[array_rand($users)];
            $user = \App\Models\User::find($userId);

            // Login activity
            $activityLogs[] = [
                'user_id' => $userId,
                'action' => 'login',
                'model' => 'User',
                'model_id' => $userId,
                'description' => 'User ' . $user->name . ' berhasil login',
                'created_at' => Carbon::now()->subDays(rand(1, 30))->subHours(rand(1, 24)),
            ];

            // Sometimes add logout (80% chance)
            if (rand(1, 10) <= 8) {
                $activityLogs[] = [
                    'user_id' => $userId,
                    'action' => 'logout',
                    'model' => 'User',
                    'model_id' => $userId,
                    'description' => 'User ' . $user->name . ' logout',
                    'created_at' => Carbon::now()->subDays(rand(1, 30))->subHours(rand(1, 24)),
                ];
            }
        }

        // Add some item creation/update activities
        $items = \App\Models\Item::with('category')->get();
        foreach ($items as $item) {
            // Item creation
            $activityLogs[] = [
                'user_id' => rand(1, 2), // Admin users
                'action' => 'create',
                'model' => 'Item',
                'model_id' => $item->id,
                'description' => 'Barang ' . $item->name . ' berhasil dibuat',
                'created_at' => Carbon::now()->subDays(rand(30, 60)),
            ];

            // Sometimes add updates
            if (rand(1, 3) === 1) {
                $activityLogs[] = [
                    'user_id' => rand(1, 2),
                    'action' => 'update',
                    'model' => 'Item',
                    'model_id' => $item->id,
                    'description' => 'Barang ' . $item->name . ' berhasil diupdate',
                    'created_at' => Carbon::now()->subDays(rand(1, 30)),
                ];
            }
        }

        // Add user creation activities
        $allUsers = \App\Models\User::all();
        foreach ($allUsers as $user) {
            $activityLogs[] = [
                'user_id' => 1, // Super admin
                'action' => 'create',
                'model' => 'User',
                'model_id' => $user->id,
                'description' => 'User ' . $user->name . ' berhasil dibuat',
                'created_at' => Carbon::now()->subDays(rand(60, 90)),
            ];
        }

        // Sort activities by creation date
        usort($activityLogs, function($a, $b) {
            return strtotime($a['created_at']) - strtotime($b['created_at']);
        });

        // Insert all activity logs
        foreach ($activityLogs as $log) {
            \App\Models\ActivityLog::create($log);
        }
    }
}
