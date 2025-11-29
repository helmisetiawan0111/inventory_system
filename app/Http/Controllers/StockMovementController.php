<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StockMovementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin_gudang')->except(['history']);
    }

    /**
     * Form stok masuk
     */
    public function stockIn()
    {
        $items = Item::orderBy('name')->get();
        return view('stock.in', compact('items'));
    }

    /**
     * Proses stok masuk
     */
    public function processStockIn(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $item = Item::findOrFail($request->item_id);

            // Update stok item
            $item->updateStock($request->quantity, 'in');

            // Buat record stock movement
            $movement = StockMovement::create([
                'item_id' => $request->item_id,
                'type' => 'in',
                'quantity' => $request->quantity,
                'date' => $request->date,
                'notes' => $request->notes,
                'user_id' => auth()->id(),
            ]);

            // Log aktivitas
            ActivityLog::log(
                auth()->id(),
                'stock_in',
                'StockMovement',
                $movement->id,
                'Stok masuk: ' . $item->name . ' (+' . $request->quantity . ')'
            );
        });

        return redirect()->back()->with('success', 'Stok masuk berhasil dicatat.');
    }

    /**
     * Form stok keluar
     */
    public function stockOut()
    {
        $items = Item::where('current_stock', '>', 0)->orderBy('name')->get();
        return view('stock.out', compact('items'));
    }

    /**
     * Proses stok keluar
     */
    public function processStockOut(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $item = Item::findOrFail($request->item_id);

        // Cek stok cukup
        if ($item->current_stock < $request->quantity) {
            return redirect()->back()
                ->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $item->current_stock)
                ->withInput();
        }

        DB::transaction(function () use ($request, $item) {
            // Update stok item
            $item->updateStock($request->quantity, 'out');

            // Buat record stock movement
            $movement = StockMovement::create([
                'item_id' => $request->item_id,
                'type' => 'out',
                'quantity' => $request->quantity,
                'date' => $request->date,
                'notes' => $request->notes,
                'user_id' => auth()->id(),
            ]);

            // Log aktivitas
            ActivityLog::log(
                auth()->id(),
                'stock_out',
                'StockMovement',
                $movement->id,
                'Stok keluar: ' . $item->name . ' (-' . $request->quantity . ')'
            );
        });

        return redirect()->back()->with('success', 'Stok keluar berhasil dicatat.');
    }

    /**
     * Riwayat pergerakan stok
     */
    public function history(Request $request)
    {
        $query = StockMovement::with(['item.category', 'item.supplier', 'user']);

        // Filter berdasarkan item
        if ($request->has('item_id') && !empty($request->item_id)) {
            $query->where('item_id', $request->item_id);
        }

        // Filter berdasarkan tipe
        if ($request->has('type') && !empty($request->type)) {
            $query->where('type', $request->type);
        }

        // Filter berdasarkan tanggal
        if ($request->has('start_date') && !empty($request->start_date)) {
            $query->where('date', '>=', $request->start_date);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $query->where('date', '<=', $request->end_date);
        }

        // Filter berdasarkan user
        if ($request->has('user_id') && !empty($request->user_id)) {
            $query->where('user_id', $request->user_id);
        }

        $movements = $query->orderBy('date', 'desc')
                           ->orderBy('created_at', 'desc')
                           ->paginate(20);

        $items = Item::orderBy('name')->get();
        $users = \App\Models\User::orderBy('name')->get();

        return view('stock.history', compact('movements', 'items', 'users'));
    }

    /**
     * Update stok manual (untuk koreksi)
     */
    public function adjustStock(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'adjustment_type' => 'required|in:add,subtract,set',
            'quantity' => 'required|integer|min:0',
            'notes' => 'required|string',
        ]);

        DB::transaction(function () use ($request) {
            $item = Item::findOrFail($request->item_id);
            $oldStock = $item->current_stock;

            switch ($request->adjustment_type) {
                case 'add':
                    $item->current_stock += $request->quantity;
                    $type = 'in';
                    $quantity = $request->quantity;
                    break;
                case 'subtract':
                    if ($item->current_stock < $request->quantity) {
                        throw new \Exception('Stok tidak mencukupi untuk pengurangan.');
                    }
                    $item->current_stock -= $request->quantity;
                    $type = 'out';
                    $quantity = $request->quantity;
                    break;
                case 'set':
                    $quantity = $request->quantity - $item->current_stock;
                    $type = $quantity > 0 ? 'in' : 'out';
                    $quantity = abs($quantity);
                    $item->current_stock = $request->quantity;
                    break;
            }

            $item->save();

            // Buat record stock movement
            $movement = StockMovement::create([
                'item_id' => $request->item_id,
                'type' => $type,
                'quantity' => $quantity,
                'date' => now()->toDateString(),
                'notes' => 'Penyesuaian stok: ' . $request->notes,
                'user_id' => auth()->id(),
            ]);

            // Log aktivitas
            ActivityLog::log(
                auth()->id(),
                'stock_adjustment',
                'StockMovement',
                $movement->id,
                'Penyesuaian stok: ' . $item->name . ' dari ' . $oldStock . ' menjadi ' . $item->current_stock
            );
        });

        return redirect()->back()->with('success', 'Stok berhasil disesuaikan.');
    }
}
