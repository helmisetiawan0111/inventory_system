<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarcodeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin_gudang')->except(['scan', 'findByBarcode']);
    }

    /**
     * Halaman utama barcode management
     */
    public function index(Request $request)
    {
        $query = Item::select('id', 'name', 'code', 'barcode', 'current_stock', 'unit', 'image');

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $items = $query->paginate(15);
        return view('barcode.index', compact('items'));
    }

    /**
     * Halaman scan barcode
     */
    public function scan()
    {
        return view('barcode.scan');
    }

    /**
     * Cari item berdasarkan barcode (API)
     */
    public function findByBarcode(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string',
        ]);

        $item = Item::with(['category', 'supplier'])
                   ->where('barcode', $request->barcode)
                   ->orWhere('code', $request->barcode)
                   ->first();

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak ditemukan'
            ]);
        }

        return response()->json([
            'success' => true,
            'item' => [
                'id' => $item->id,
                'name' => $item->name,
                'code' => $item->code,
                'barcode' => $item->barcode,
                'category' => $item->category?->name,
                'supplier' => $item->supplier?->name,
                'current_stock' => $item->current_stock,
                'unit' => $item->unit,
                'price' => $item->price,
                'location' => $item->location,
            ]
        ]);
    }

    /**
     * Update stok via barcode scan
     */
    public function updateStockByBarcode(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $item = Item::where('barcode', $request->barcode)
                   ->orWhere('code', $request->barcode)
                   ->first();

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak ditemukan'
            ]);
        }

        DB::transaction(function () use ($request, $item) {
            // Validasi stok untuk pengeluaran
            if ($request->type === 'out' && $item->current_stock < $request->quantity) {
                throw new \Exception('Stok tidak mencukupi');
            }

            // Update stok
            $item->updateStock($request->quantity, $request->type);

            // Buat record stock movement
            $movement = StockMovement::create([
                'item_id' => $item->id,
                'type' => $request->type,
                'quantity' => $request->quantity,
                'date' => now()->toDateString(),
                'notes' => 'Via barcode scan: ' . ($request->notes ?: 'Tidak ada catatan'),
                'user_id' => auth()->id(),
            ]);

            // Log aktivitas
            ActivityLog::log(
                auth()->id(),
                'stock_' . $request->type . '_scan',
                'StockMovement',
                $movement->id,
                'Stok ' . ($request->type === 'in' ? 'masuk' : 'keluar') . ' via scan: ' . $item->name . ' (' . $request->quantity . ')'
            );
        });

        return response()->json([
            'success' => true,
            'message' => 'Stok berhasil diupdate',
            'new_stock' => $item->fresh()->current_stock
        ]);
    }

    /**
     * Generate barcode untuk item
     */
    public function generateBarcode(Item $item)
    {
        // Regenerate barcode jika belum ada
        if (!$item->barcode) {
            $item->update(['barcode' => Item::generateBarcode()]);
        }

        return view('barcode.generate', compact('item'));
    }

    /**
     * Halaman generate barcode massal
     */
    public function bulkGenerate()
    {
        $itemsWithoutBarcode = Item::whereNull('barcode')->orWhere('barcode', '')->get();
        $totalItems = Item::count();
        $itemsWithBarcode = $totalItems - $itemsWithoutBarcode->count();

        return view('barcode.bulk', compact('itemsWithoutBarcode', 'totalItems', 'itemsWithBarcode'));
    }

    /**
     * Proses generate barcode massal
     */
    public function processBulkGenerate(Request $request)
    {
        $request->validate([
            'item_ids' => 'required|array',
            'item_ids.*' => 'exists:items,id',
        ]);

        $items = Item::whereIn('id', $request->item_ids)->get();
        $generated = 0;

        foreach ($items as $item) {
            if (!$item->barcode) {
                $item->update(['barcode' => Item::generateBarcode()]);
                $generated++;

                // Log aktivitas
                ActivityLog::log(
                    auth()->id(),
                    'generate_barcode',
                    'Item',
                    $item->id,
                    'Barcode di-generate untuk: ' . $item->name
                );
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Berhasil generate barcode untuk {$generated} barang",
            'generated' => $generated
        ]);
    }

    /**
     * Print barcode dalam batch
     */
    public function printBarcode(Request $request)
    {
        $request->validate([
            'item_ids' => 'required|array',
            'item_ids.*' => 'exists:items,id',
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        $items = Item::whereIn('id', $request->item_ids)->get();

        // Pastikan semua item memiliki barcode
        foreach ($items as $item) {
            if (!$item->barcode) {
                $item->update(['barcode' => Item::generateBarcode()]);
            }
        }

        return view('barcode.print', compact('items'));
    }
}
