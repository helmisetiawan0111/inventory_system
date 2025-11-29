<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin_gudang')->except(['index', 'show']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Item::with(['category', 'supplier']);

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%")
                  ->orWhereHas('category', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('supplier', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by category
        if ($request->has('category') && !empty($request->category)) {
            $query->where('category_id', $request->category);
        }

        // Filter by stock status
        if ($request->has('stock_status') && !empty($request->stock_status)) {
            switch ($request->stock_status) {
                case 'low_stock':
                    $query->whereRaw('current_stock <= min_stock');
                    break;
                case 'out_of_stock':
                    $query->where('current_stock', 0);
                    break;
                case 'in_stock':
                    $query->where('current_stock', '>', 0);
                    break;
            }
        }

        $items = $query->paginate(15);
        $categories = Category::all();

        return view('items.index', compact('items', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $suppliers = Supplier::all();

        return view('items.create', compact('categories', 'suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'unit' => 'required|string|max:50',
            'location' => 'nullable|string|max:100',
            'min_stock' => 'required|integer|min:0',
            'current_stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
        ]);

        $data = $request->all();

        // Generate kode otomatis
        $data['code'] = Item::generateCode();

        // Generate barcode otomatis
        $data['barcode'] = Item::generateBarcode();

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('items', 'public');
            $data['image'] = $imagePath;
        }

        $item = Item::create($data);

        // Log aktivitas
        ActivityLog::log(
            auth()->id(),
            'create',
            'Item',
            $item->id,
            'Barang ' . $item->name . ' berhasil dibuat'
        );

        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        $item->load(['category', 'supplier', 'stockMovements' => function($query) {
            $query->orderBy('created_at', 'desc')->limit(10);
        }]);

        return view('items.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        $categories = Category::all();
        $suppliers = Supplier::all();

        return view('items.edit', compact('item', 'categories', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'unit' => 'required|string|max:50',
            'location' => 'nullable|string|max:100',
            'min_stock' => 'required|integer|min:0',
            'current_stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
        ]);

        $data = $request->all();

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($item->image && Storage::disk('public')->exists($item->image)) {
                Storage::disk('public')->delete($item->image);
            }

            $imagePath = $request->file('image')->store('items', 'public');
            $data['image'] = $imagePath;
        }

        $item->update($data);

        // Log aktivitas
        ActivityLog::log(
            auth()->id(),
            'update',
            'Item',
            $item->id,
            'Barang ' . $item->name . ' berhasil diupdate'
        );

        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        // Delete image if exists
        if ($item->image && Storage::disk('public')->exists($item->image)) {
            Storage::disk('public')->delete($item->image);
        }

        $itemName = $item->name;

        $item->delete();

        // Log aktivitas
        ActivityLog::log(
            auth()->id(),
            'delete',
            'Item',
            $item->id,
            'Barang ' . $itemName . ' berhasil dihapus'
        );

        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil dihapus.');
    }

    /**
     * Generate barcode untuk item
     */
    public function generateBarcode(Item $item)
    {
        return view('items.barcode', compact('item'));
    }

    /**
     * Print barcode
     */
    public function printBarcode(Request $request)
    {
        $request->validate([
            'item_ids' => 'required|array',
            'item_ids.*' => 'exists:items,id',
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        $items = Item::whereIn('id', $request->item_ids)->get();

        return view('items.print_barcode', compact('items'));
    }
}
