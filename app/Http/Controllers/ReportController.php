<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\StockMovement;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Halaman utama laporan
     */
    public function index()
    {
        return view('reports.index');
    }

    /**
     * Laporan stok barang
     */
    public function stockReport(Request $request)
    {
        $query = Item::with(['category', 'supplier']);

        // Filter berdasarkan kategori
        if ($request->has('category_id') && !empty($request->category_id)) {
            $query->where('category_id', $request->category_id);
        }

        // Filter berdasarkan supplier
        if ($request->has('supplier_id') && !empty($request->supplier_id)) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // Filter berdasarkan status stok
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

        $items = $query->get();
        $categories = Category::all();
        $suppliers = Supplier::all();

        // Calculate summary statistics
        $totalItems = Item::count();
        $inStockCount = Item::where('current_stock', '>', 0)->count();
        $lowStockCount = Item::whereRaw('current_stock <= min_stock AND current_stock > 0')->count();
        $outOfStockCount = Item::where('current_stock', 0)->count();
        $totalValue = Item::sum(\DB::raw('current_stock * price'));

        // Get filtered items for specific tabs
        $lowStockItems = Item::with(['category', 'supplier'])
                            ->whereRaw('current_stock <= min_stock AND current_stock > 0')
                            ->orderBy('current_stock')
                            ->get();

        $outOfStockItems = Item::with(['category', 'supplier'])
                              ->where('current_stock', 0)
                              ->orderBy('updated_at', 'desc')
                              ->get();

        if ($request->has('export')) {
            return $this->exportStockReport($items, $request->export);
        }

        return view('reports.stock', compact(
            'items',
            'categories',
            'suppliers',
            'totalItems',
            'inStockCount',
            'lowStockCount',
            'outOfStockCount',
            'totalValue',
            'lowStockItems',
            'outOfStockItems'
        ));
    }

    /**
     * Laporan pergerakan stok
     */
    public function movementReport(Request $request)
    {
        $query = StockMovement::with(['item.category', 'item.supplier', 'user']);

        // Filter berdasarkan tanggal
        if ($request->has('start_date') && !empty($request->start_date)) {
            $query->where('date', '>=', $request->start_date);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $query->where('date', '<=', $request->end_date);
        }

        // Filter berdasarkan tipe
        if ($request->has('type') && !empty($request->type)) {
            $query->where('type', $request->type);
        }

        // Filter berdasarkan item
        if ($request->has('item_id') && !empty($request->item_id)) {
            $query->where('item_id', $request->item_id);
        }

        $movements = $query->orderBy('date', 'desc')->get();
        $items = Item::orderBy('name')->get();

        if ($request->has('export')) {
            return $this->exportMovementReport($movements, $request->export);
        }

        return view('reports.movement', compact('movements', 'items'));
    }

    /**
     * Laporan berdasarkan kategori
     */
    public function categoryReport(Request $request)
    {
        $categories = Category::with(['items' => function($query) {
            $query->with('supplier');
        }])->withCount('items')->get();

        if ($request->has('export')) {
            return $this->exportCategoryReport($categories, $request->export);
        }

        return view('reports.category', compact('categories'));
    }

    /**
     * Laporan stok minimum
     */
    public function lowStockReport(Request $request)
    {
        $items = Item::with(['category', 'supplier'])
                    ->whereRaw('current_stock <= min_stock')
                    ->orderBy('current_stock')
                    ->get();

        if ($request->has('export')) {
            return $this->exportLowStockReport($items, $request->export);
        }

        return view('reports.low_stock', compact('items'));
    }

    /**
     * Laporan stok habis
     */
    public function outOfStockReport(Request $request)
    {
        $items = Item::with(['category', 'supplier'])
                    ->where('current_stock', 0)
                    ->orderBy('updated_at', 'desc')
                    ->get();

        if ($request->has('export')) {
            return $this->exportOutOfStockReport($items, $request->export);
        }

        return view('reports.out_of_stock', compact('items'));
    }

    /**
     * Laporan stok masuk
     */
    public function stockInReport(Request $request)
    {
        $query = StockMovement::with(['item.category', 'item.supplier', 'user'])
                             ->where('type', 'in');

        // Filter berdasarkan tanggal
        if ($request->has('start_date') && !empty($request->start_date)) {
            $query->where('date', '>=', $request->start_date);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $query->where('date', '<=', $request->end_date);
        }

        // Filter berdasarkan item
        if ($request->has('item_id') && !empty($request->item_id)) {
            $query->where('item_id', $request->item_id);
        }

        $movements = $query->orderBy('date', 'desc')->get();
        $items = Item::orderBy('name')->get();
        $totalQuantity = $movements->sum('quantity');
        $totalValue = $movements->sum(function($movement) {
            return $movement->quantity * $movement->item->price;
        });

        if ($request->has('export')) {
            return $this->exportStockInReport($movements, $request->export);
        }

        return view('reports.stock_in', compact('movements', 'items', 'totalQuantity', 'totalValue'));
    }

    /**
     * Laporan stok keluar
     */
    public function stockOutReport(Request $request)
    {
        $query = StockMovement::with(['item.category', 'item.supplier', 'user'])
                             ->where('type', 'out');

        // Filter berdasarkan tanggal
        if ($request->has('start_date') && !empty($request->start_date)) {
            $query->where('date', '>=', $request->start_date);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $query->where('date', '<=', $request->end_date);
        }

        // Filter berdasarkan item
        if ($request->has('item_id') && !empty($request->item_id)) {
            $query->where('item_id', $request->item_id);
        }

        $movements = $query->orderBy('date', 'desc')->get();
        $items = Item::orderBy('name')->get();
        $totalQuantity = $movements->sum('quantity');
        $totalValue = $movements->sum(function($movement) {
            return $movement->quantity * $movement->item->price;
        });

        if ($request->has('export')) {
            return $this->exportStockOutReport($movements, $request->export);
        }

        return view('reports.stock_out', compact('movements', 'items', 'totalQuantity', 'totalValue'));
    }

    /**
     * Laporan ringkasan pergerakan stok
     */
    public function movementSummaryReport(Request $request)
    {
        // Filter berdasarkan tanggal
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        // Data pergerakan stok masuk
        $stockIn = StockMovement::with('item')
                               ->where('type', 'in')
                               ->whereBetween('date', [$startDate, $endDate])
                               ->selectRaw('item_id, SUM(quantity) as total_quantity, SUM(quantity * (SELECT price FROM items WHERE id = stock_movements.item_id)) as total_value')
                               ->groupBy('item_id')
                               ->get();

        // Data pergerakan stok keluar
        $stockOut = StockMovement::with('item')
                                ->where('type', 'out')
                                ->whereBetween('date', [$startDate, $endDate])
                                ->selectRaw('item_id, SUM(quantity) as total_quantity, SUM(quantity * (SELECT price FROM items WHERE id = stock_movements.item_id)) as total_value')
                                ->groupBy('item_id')
                                ->get();

        // Gabungkan data
        $summary = [];
        $allItemIds = collect($stockIn->pluck('item_id'))->merge($stockOut->pluck('item_id'))->unique();

        foreach ($allItemIds as $itemId) {
            $item = Item::find($itemId);
            if ($item) {
                $inData = $stockIn->where('item_id', $itemId)->first();
                $outData = $stockOut->where('item_id', $itemId)->first();

                $summary[] = [
                    'item' => $item,
                    'stock_in_quantity' => $inData ? $inData->total_quantity : 0,
                    'stock_in_value' => $inData ? $inData->total_value : 0,
                    'stock_out_quantity' => $outData ? $outData->total_quantity : 0,
                    'stock_out_value' => $outData ? $outData->total_value : 0,
                    'net_quantity' => ($inData ? $inData->total_quantity : 0) - ($outData ? $outData->total_quantity : 0),
                    'net_value' => ($inData ? $inData->total_value : 0) - ($outData ? $outData->total_value : 0),
                ];
            }
        }

        // Total summary
        $totalStockIn = $stockIn->sum('total_quantity');
        $totalStockOut = $stockOut->sum('total_quantity');
        $totalValueIn = $stockIn->sum('total_value');
        $totalValueOut = $stockOut->sum('total_value');

        if ($request->has('export')) {
            return $this->exportMovementSummaryReport($summary, $request->export);
        }

        return view('reports.movement_summary', compact(
            'summary',
            'startDate',
            'endDate',
            'totalStockIn',
            'totalStockOut',
            'totalValueIn',
            'totalValueOut'
        ));
    }

    /**
     * Laporan berdasarkan kategori
     */
    public function reportByCategory(Request $request)
    {
        $categories = Category::with(['items' => function($query) {
            $query->with('supplier');
        }])->withCount('items')->get();

        // Hitung statistik untuk setiap kategori
        $categoriesWithStats = $categories->map(function($category) {
            $items = $category->items;
            $totalItems = $items->count();
            $totalStock = $items->sum('current_stock');
            $totalValue = $items->sum(function($item) {
                return $item->current_stock * $item->price;
            });
            $lowStockItems = $items->filter(function($item) {
                return $item->current_stock <= $item->min_stock;
            })->count();
            $outOfStockItems = $items->filter(function($item) {
                return $item->current_stock == 0;
            })->count();

            return [
                'category' => $category,
                'total_items' => $totalItems,
                'total_stock' => $totalStock,
                'total_value' => $totalValue,
                'low_stock_items' => $lowStockItems,
                'out_of_stock_items' => $outOfStockItems,
                'healthy_items' => $totalItems - $lowStockItems - $outOfStockItems,
            ];
        });

        if ($request->has('export')) {
            return $this->exportCategoryReport($categoriesWithStats, $request->export);
        }

        return view('reports.category', compact('categoriesWithStats'));
    }

    /**
     * Laporan ringkasan kategori
     */
    public function categorySummaryReport(Request $request)
    {
        $categories = Category::with(['items' => function($query) {
            $query->with('supplier');
        }])->withCount('items')->get();

        // Hitung statistik untuk setiap kategori
        $categoriesWithStats = $categories->map(function($category) {
            $items = $category->items;
            $totalItems = $items->count();
            $totalStock = $items->sum('current_stock');
            $totalValue = $items->sum(function($item) {
                return $item->current_stock * $item->price;
            });
            $lowStockItems = $items->filter(function($item) {
                return $item->current_stock <= $item->min_stock;
            })->count();
            $outOfStockItems = $items->filter(function($item) {
                return $item->current_stock == 0;
            })->count();

            return [
                'category' => $category,
                'total_items' => $totalItems,
                'total_stock' => $totalStock,
                'total_value' => $totalValue,
                'low_stock_items' => $lowStockItems,
                'out_of_stock_items' => $outOfStockItems,
                'healthy_items' => $totalItems - $lowStockItems - $outOfStockItems,
            ];
        });

        if ($request->has('export')) {
            return $this->exportCategoryReport($categoriesWithStats, $request->export);
        }

        return view('reports.category_summary', compact('categoriesWithStats'));
    }

    /**
     * Laporan berdasarkan supplier
     */
    public function reportBySupplier(Request $request)
    {
        $suppliers = Supplier::with(['items' => function($query) {
            $query->with('category');
        }])->withCount('items')->get();

        // Hitung statistik untuk setiap supplier
        $suppliersWithStats = $suppliers->map(function($supplier) {
            $items = $supplier->items;
            $totalItems = $items->count();
            $totalStock = $items->sum('current_stock');
            $totalValue = $items->sum(function($item) {
                return $item->current_stock * $item->price;
            });
            $lowStockItems = $items->filter(function($item) {
                return $item->current_stock <= $item->min_stock;
            })->count();
            $outOfStockItems = $items->filter(function($item) {
                return $item->current_stock == 0;
            })->count();

            return [
                'supplier' => $supplier,
                'total_items' => $totalItems,
                'total_stock' => $totalStock,
                'total_value' => $totalValue,
                'low_stock_items' => $lowStockItems,
                'out_of_stock_items' => $outOfStockItems,
                'healthy_items' => $totalItems - $lowStockItems - $outOfStockItems,
            ];
        });

        if ($request->has('export')) {
            return $this->exportSupplierReport($suppliersWithStats, $request->export);
        }

        return view('reports.supplier', compact('suppliersWithStats'));
    }

    /**
     * Laporan performa supplier
     */
    public function supplierPerformanceReport(Request $request)
    {
        // Filter berdasarkan tanggal
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        $suppliers = Supplier::with(['items' => function($query) {
            $query->with('category');
        }])->withCount('items')->get();

        // Hitung performa supplier berdasarkan pergerakan stok
        $suppliersWithPerformance = $suppliers->map(function($supplier) use ($startDate, $endDate) {
            $items = $supplier->items;
            $totalItems = $items->count();
            $totalStock = $items->sum('current_stock');
            $totalValue = $items->sum(function($item) {
                return $item->current_stock * $item->price;
            });

            // Hitung pergerakan stok dalam periode
            $stockInMovements = StockMovement::where('type', 'in')
                ->whereBetween('date', [$startDate, $endDate])
                ->whereIn('item_id', $items->pluck('id'))
                ->sum('quantity');

            $stockOutMovements = StockMovement::where('type', 'out')
                ->whereBetween('date', [$startDate, $endDate])
                ->whereIn('item_id', $items->pluck('id'))
                ->sum('quantity');

            $stockInValue = StockMovement::where('type', 'in')
                ->whereBetween('date', [$startDate, $endDate])
                ->whereIn('item_id', $items->pluck('id'))
                ->sum(\DB::raw('quantity * (SELECT price FROM items WHERE id = stock_movements.item_id)'));

            $stockOutValue = StockMovement::where('type', 'out')
                ->whereBetween('date', [$startDate, $endDate])
                ->whereIn('item_id', $items->pluck('id'))
                ->sum(\DB::raw('quantity * (SELECT price FROM items WHERE id = stock_movements.item_id)'));

            // Hitung turnover rate
            $turnoverRate = $totalStock > 0 ? ($stockOutMovements / $totalStock) * 100 : 0;

            // Hitung performa berdasarkan kriteria
            $performanceScore = 0;
            $performanceGrade = 'D';

            if ($totalItems > 0) {
                // Stok sehat (30%)
                $healthyItems = $items->filter(function($item) {
                    return $item->current_stock > $item->min_stock;
                })->count();
                $healthyScore = ($healthyItems / $totalItems) * 30;

                // Turnover rate (40%)
                $turnoverScore = min($turnoverRate * 4, 40); // Max 40 points

                // Nilai inventory (30%)
                $valueScore = min(($totalValue / 1000000) * 30, 30); // Max 30 points for 1M value

                $performanceScore = $healthyScore + $turnoverScore + $valueScore;

                if ($performanceScore >= 80) {
                    $performanceGrade = 'A';
                } elseif ($performanceScore >= 70) {
                    $performanceGrade = 'B';
                } elseif ($performanceScore >= 60) {
                    $performanceGrade = 'C';
                }
            }

            return [
                'supplier' => $supplier,
                'total_items' => $totalItems,
                'total_stock' => $totalStock,
                'total_value' => $totalValue,
                'stock_in_quantity' => $stockInMovements,
                'stock_out_quantity' => $stockOutMovements,
                'stock_in_value' => $stockInValue,
                'stock_out_value' => $stockOutValue,
                'turnover_rate' => $turnoverRate,
                'performance_score' => $performanceScore,
                'performance_grade' => $performanceGrade,
            ];
        });

        if ($request->has('export')) {
            return $this->exportSupplierPerformanceReport($suppliersWithPerformance, $request->export);
        }

        return view('reports.supplier_performance', compact('suppliersWithPerformance', 'startDate', 'endDate'));
    }

    /**
     * Export laporan stok ke Excel/PDF
     */
    private function exportStockReport($items, $format)
    {
        $data = [
            'items' => $items,
            'generated_at' => now(),
            'generated_by' => auth()->user()->name,
        ];

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.exports.stock_pdf', $data);
            return $pdf->download('laporan_stok_' . now()->format('Y-m-d') . '.pdf');
        } elseif ($format === 'excel') {
            return Excel::download(new \App\Exports\StockReportExport($items), 'laporan_stok_' . now()->format('Y-m-d') . '.xlsx');
        }
    }

    /**
     * Export laporan pergerakan stok
     */
    private function exportMovementReport($movements, $format)
    {
        $data = [
            'movements' => $movements,
            'generated_at' => now(),
            'generated_by' => auth()->user()->name,
        ];

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.exports.movement_pdf', $data);
            return $pdf->download('laporan_pergerakan_stok_' . now()->format('Y-m-d') . '.pdf');
        } elseif ($format === 'excel') {
            return Excel::download(new \App\Exports\MovementReportExport($movements), 'laporan_pergerakan_stok_' . now()->format('Y-m-d') . '.xlsx');
        }
    }

    /**
     * Export laporan kategori
     */
    private function exportCategoryReport($categories, $format)
    {
        $data = [
            'categories' => $categories,
            'generated_at' => now(),
            'generated_by' => auth()->user()->name,
        ];

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.exports.category_pdf', $data);
            return $pdf->download('laporan_kategori_' . now()->format('Y-m-d') . '.pdf');
        } elseif ($format === 'excel') {
            return Excel::download(new \App\Exports\CategoryReportExport($categories), 'laporan_kategori_' . now()->format('Y-m-d') . '.xlsx');
        }
    }

    /**
     * Export laporan stok minimum
     */
    private function exportLowStockReport($items, $format)
    {
        $data = [
            'items' => $items,
            'generated_at' => now(),
            'generated_by' => auth()->user()->name,
        ];

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.exports.low_stock_pdf', $data);
            return $pdf->download('laporan_stok_minimum_' . now()->format('Y-m-d') . '.pdf');
        } elseif ($format === 'excel') {
            return Excel::download(new \App\Exports\LowStockReportExport($items), 'laporan_stok_minimum_' . now()->format('Y-m-d') . '.xlsx');
        }
    }

    /**
     * Export laporan stok habis
     */
    private function exportOutOfStockReport($items, $format)
    {
        $data = [
            'items' => $items,
            'generated_at' => now(),
            'generated_by' => auth()->user()->name,
        ];

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.exports.out_of_stock_pdf', $data);
            return $pdf->download('laporan_stok_habis_' . now()->format('Y-m-d') . '.pdf');
        } elseif ($format === 'excel') {
            return Excel::download(new \App\Exports\OutOfStockReportExport($items), 'laporan_stok_habis_' . now()->format('Y-m-d') . '.xlsx');
        }
    }

    /**
     * Export laporan stok masuk
     */
    private function exportStockInReport($movements, $format)
    {
        $data = [
            'movements' => $movements,
            'generated_at' => now(),
            'generated_by' => auth()->user()->name,
        ];

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.exports.stock_in_pdf', $data);
            return $pdf->download('laporan_stok_masuk_' . now()->format('Y-m-d') . '.pdf');
        } elseif ($format === 'excel') {
            return Excel::download(new \App\Exports\StockInReportExport($movements), 'laporan_stok_masuk_' . now()->format('Y-m-d') . '.xlsx');
        }
    }

    /**
     * Export laporan stok keluar
     */
    private function exportStockOutReport($movements, $format)
    {
        $data = [
            'movements' => $movements,
            'generated_at' => now(),
            'generated_by' => auth()->user()->name,
        ];

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.exports.stock_out_pdf', $data);
            return $pdf->download('laporan_stok_keluar_' . now()->format('Y-m-d') . '.pdf');
        } elseif ($format === 'excel') {
            return Excel::download(new \App\Exports\StockOutReportExport($movements), 'laporan_stok_keluar_' . now()->format('Y-m-d') . '.xlsx');
        }
    }

    /**
     * Export laporan ringkasan pergerakan stok
     */
    private function exportMovementSummaryReport($summary, $format)
    {
        $data = [
            'summary' => $summary,
            'generated_at' => now(),
            'generated_by' => auth()->user()->name,
        ];

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.exports.movement_summary_pdf', $data);
            return $pdf->download('laporan_ringkasan_pergerakan_' . now()->format('Y-m-d') . '.pdf');
        } elseif ($format === 'excel') {
            return Excel::download(new \App\Exports\MovementSummaryReportExport($summary), 'laporan_ringkasan_pergerakan_' . now()->format('Y-m-d') . '.xlsx');
        }
    }

    /**
     * Export laporan berdasarkan supplier
     */
    private function exportSupplierReport($suppliersWithStats, $format)
    {
        $data = [
            'suppliers' => $suppliersWithStats,
            'generated_at' => now(),
            'generated_by' => auth()->user()->name,
        ];

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.exports.supplier_pdf', $data);
            return $pdf->download('laporan_per_supplier_' . now()->format('Y-m-d') . '.pdf');
        } elseif ($format === 'excel') {
            return Excel::download(new \App\Exports\SupplierReportExport($suppliersWithStats), 'laporan_per_supplier_' . now()->format('Y-m-d') . '.xlsx');
        }
    }

    /**
     * Laporan nilai inventory
     */
    public function inventoryValueReport(Request $request)
    {
        // Total inventory value
        $totalValue = Item::sum(\DB::raw('current_stock * price'));

        // Value by category
        $categoriesValue = Category::with(['items' => function($query) {
            $query->select('id', 'category_id', 'current_stock', 'price');
        }])->get()->map(function($category) {
            $totalValue = $category->items->sum(function($item) {
                return $item->current_stock * $item->price;
            });
            $totalStock = $category->items->sum('current_stock');
            $itemCount = $category->items->count();

            return [
                'category' => $category,
                'total_value' => $totalValue,
                'total_stock' => $totalStock,
                'item_count' => $itemCount,
                'avg_price' => $itemCount > 0 ? $totalValue / $itemCount : 0,
            ];
        })->sortByDesc('total_value');

        // Value by supplier
        $suppliersValue = Supplier::with(['items' => function($query) {
            $query->select('id', 'supplier_id', 'current_stock', 'price');
        }])->get()->map(function($supplier) {
            $totalValue = $supplier->items->sum(function($item) {
                return $item->current_stock * $item->price;
            });
            $totalStock = $supplier->items->sum('current_stock');
            $itemCount = $supplier->items->count();

            return [
                'supplier' => $supplier,
                'total_value' => $totalValue,
                'total_stock' => $totalStock,
                'item_count' => $itemCount,
                'avg_price' => $itemCount > 0 ? $totalValue / $itemCount : 0,
            ];
        })->sortByDesc('total_value');

        // Top items by value
        $topItemsByValue = Item::with(['category', 'supplier'])
            ->select('id', 'name', 'current_stock', 'price', 'category_id', 'supplier_id')
            ->get()
            ->map(function($item) {
                return [
                    'item' => $item,
                    'total_value' => $item->current_stock * $item->price,
                ];
            })
            ->sortByDesc('total_value')
            ->take(10);

        // Summary statistics
        $totalItems = Item::count();
        $totalStock = Item::sum('current_stock');
        $avgItemValue = $totalItems > 0 ? $totalValue / $totalItems : 0;

        if ($request->has('export')) {
            return $this->exportInventoryValueReport(compact(
                'totalValue', 'categoriesValue', 'suppliersValue', 'topItemsByValue',
                'totalItems', 'totalStock', 'avgItemValue'
            ), $request->export);
        }

        return view('reports.inventory_value', compact(
            'totalValue', 'categoriesValue', 'suppliersValue', 'topItemsByValue',
            'totalItems', 'totalStock', 'avgItemValue'
        ));
    }

    /**
     * Export laporan performa supplier
     */
    private function exportSupplierPerformanceReport($suppliersWithPerformance, $format)
    {
        $data = [
            'suppliers' => $suppliersWithPerformance,
            'generated_at' => now(),
            'generated_by' => auth()->user()->name,
        ];

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.exports.supplier_performance_pdf', $data);
            return $pdf->download('laporan_performa_supplier_' . now()->format('Y-m-d') . '.pdf');
        } elseif ($format === 'excel') {
            return Excel::download(new \App\Exports\SupplierPerformanceReportExport($suppliersWithPerformance), 'laporan_performa_supplier_' . now()->format('Y-m-d') . '.xlsx');
        }
    }

    /**
     * Laporan analisis biaya
     */
    public function costAnalysisReport(Request $request)
    {
        // Filter berdasarkan tanggal
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        // Total inventory carrying cost (nilai inventory)
        $totalInventoryValue = Item::sum(\DB::raw('current_stock * price'));

        // Stock movement analysis (biaya operasional)
        $totalMovements = StockMovement::whereBetween('date', [$startDate, $endDate])->count();
        $stockInMovements = StockMovement::where('type', 'in')->whereBetween('date', [$startDate, $endDate])->count();
        $stockOutMovements = StockMovement::where('type', 'out')->whereBetween('date', [$startDate, $endDate])->count();

        // Cost by category (carrying cost per kategori)
        $categoriesCost = Category::with(['items' => function($query) {
            $query->select('id', 'category_id', 'current_stock', 'price');
        }])->get()->map(function($category) use ($totalInventoryValue, $startDate, $endDate) {
            $totalValue = $category->items->sum(function($item) {
                return $item->current_stock * $item->price;
            });
            $totalStock = $category->items->sum('current_stock');
            $itemCount = $category->items->count();

            // Movement frequency per category
            $movements = StockMovement::whereIn('item_id', $category->items->pluck('id'))
                ->whereBetween('date', [$startDate, $endDate])
                ->count();

            return [
                'category' => $category,
                'total_value' => $totalValue,
                'total_stock' => $totalStock,
                'item_count' => $itemCount,
                'movement_count' => $movements,
                'carrying_cost_percentage' => $totalInventoryValue > 0 ? ($totalValue / $totalInventoryValue) * 100 : 0,
            ];
        })->sortByDesc('total_value');

        // Cost by supplier
        $suppliersCost = Supplier::with(['items' => function($query) {
            $query->select('id', 'supplier_id', 'current_stock', 'price');
        }])->get()->map(function($supplier) use ($totalInventoryValue, $startDate, $endDate) {
            $totalValue = $supplier->items->sum(function($item) {
                return $item->current_stock * $item->price;
            });
            $totalStock = $supplier->items->sum('current_stock');
            $itemCount = $supplier->items->count();

            $movements = StockMovement::whereIn('item_id', $supplier->items->pluck('id'))
                ->whereBetween('date', [$startDate, $endDate])
                ->count();

            return [
                'supplier' => $supplier,
                'total_value' => $totalValue,
                'total_stock' => $totalStock,
                'item_count' => $itemCount,
                'movement_count' => $movements,
                'carrying_cost_percentage' => $totalInventoryValue > 0 ? ($totalValue / $totalInventoryValue) * 100 : 0,
            ];
        })->sortByDesc('total_value');

        // Cost efficiency metrics
        $avgMovementsPerDay = $totalMovements > 0 ? $totalMovements / max(1, Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1) : 0;
        $stockTurnoverRatio = $totalInventoryValue > 0 ? ($stockOutMovements / max(1, $totalInventoryValue / 30)) * 30 : 0; // Monthly turnover

        // High cost items (items with high carrying cost)
        $highCostItems = Item::with(['category', 'supplier'])
            ->select('id', 'name', 'current_stock', 'price', 'category_id', 'supplier_id')
            ->get()
            ->map(function($item) use ($startDate, $endDate) {
                return [
                    'item' => $item,
                    'carrying_cost' => $item->current_stock * $item->price,
                    'movement_frequency' => $item->stockMovements()
                        ->whereBetween('date', [$startDate, $endDate])
                        ->count(),
                ];
            })
            ->sortByDesc('carrying_cost')
            ->take(10);

        if ($request->has('export')) {
            return $this->exportCostAnalysisReport(compact(
                'totalInventoryValue', 'totalMovements', 'stockInMovements', 'stockOutMovements',
                'categoriesCost', 'suppliersCost', 'avgMovementsPerDay', 'stockTurnoverRatio', 'highCostItems',
                'startDate', 'endDate'
            ), $request->export);
        }

        return view('reports.cost_analysis', compact(
            'totalInventoryValue', 'totalMovements', 'stockInMovements', 'stockOutMovements',
            'categoriesCost', 'suppliersCost', 'avgMovementsPerDay', 'stockTurnoverRatio', 'highCostItems',
            'startDate', 'endDate'
        ));
    }

    /**
     * Laporan log aktivitas
     */
    public function activityLogReport(Request $request)
    {
        $query = ActivityLog::with(['user']);

        // Filter berdasarkan tanggal
        if ($request->has('start_date') && !empty($request->start_date)) {
            $query->where('created_at', '>=', $request->start_date . ' 00:00:00');
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $query->where('created_at', '<=', $request->end_date . ' 23:59:59');
        }

        // Filter berdasarkan user
        if ($request->has('user_id') && !empty($request->user_id)) {
            $query->where('user_id', $request->user_id);
        }

        // Filter berdasarkan action
        if ($request->has('action') && !empty($request->action)) {
            $query->where('action', $request->action);
        }

        $activityLogs = $query->orderBy('created_at', 'desc')->paginate(50);
        $users = User::orderBy('name')->get();

        // Add item names to activity logs
        $activityLogs->getCollection()->transform(function($log) {
            $log->item_name = $this->getActivityItemName($log);
            return $log;
        });

        // Summary statistics
        $totalActivities = ActivityLog::count();
        $todayActivities = ActivityLog::whereDate('created_at', today())->count();
        $uniqueUsers = ActivityLog::distinct('user_id')->count('user_id');

        if ($request->has('export')) {
            return $this->exportActivityLogReport($activityLogs, $request->export);
        }

        return view('reports.activity_log', compact('activityLogs', 'users', 'totalActivities', 'todayActivities', 'uniqueUsers'));
    }

    /**
     * Laporan aktivitas user
     */
    public function userActivityReport(Request $request)
    {
        $users = User::with(['activityLogs' => function($query) {
            $query->orderBy('created_at', 'desc');
        }])->get()->map(function($user) {
            $activities = $user->activityLogs;

            // Filter by date range if provided
            if (request('start_date')) {
                $activities = $activities->where('created_at', '>=', request('start_date') . ' 00:00:00');
            }
            if (request('end_date')) {
                $activities = $activities->where('created_at', '<=', request('end_date') . ' 23:59:59');
            }

            $totalActivities = $activities->count();
            $recentActivities = $activities->take(10);

            // Activity breakdown
            $actions = $activities->groupBy('action')->map->count();

            return [
                'user' => $user,
                'total_activities' => $totalActivities,
                'recent_activities' => $recentActivities,
                'actions_breakdown' => $actions,
                'last_activity' => $activities->first() ? $activities->first()->created_at : null,
            ];
        })->sortByDesc('total_activities');

        // Overall statistics
        $totalUsers = User::count();
        $activeUsers = $users->filter(function($user) {
            return $user['total_activities'] > 0;
        })->count();

        if ($request->has('export')) {
            return $this->exportUserActivityReport($users, $request->export);
        }

        return view('reports.user_activity', compact('users', 'totalUsers', 'activeUsers'));
    }

    /**
     * Export laporan nilai inventory
     */
    private function exportInventoryValueReport($data, $format)
    {
        $data['generated_at'] = now();
        $data['generated_by'] = auth()->user()->name;

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.exports.inventory_value_pdf', $data);
            return $pdf->download('laporan_nilai_inventory_' . now()->format('Y-m-d') . '.pdf');
        } elseif ($format === 'excel') {
            return Excel::download(new \App\Exports\InventoryValueReportExport($data), 'laporan_nilai_inventory_' . now()->format('Y-m-d') . '.xlsx');
        }
    }

    /**
     * Export laporan analisis biaya
     */
    private function exportCostAnalysisReport($data, $format)
    {
        $data['generated_at'] = now();
        $data['generated_by'] = auth()->user()->name;

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.exports.cost_analysis_pdf', $data);
            return $pdf->download('laporan_analisis_biaya_' . now()->format('Y-m-d') . '.pdf');
        } elseif ($format === 'excel') {
            return Excel::download(new \App\Exports\CostAnalysisReportExport($data), 'laporan_analisis_biaya_' . now()->format('Y-m-d') . '.xlsx');
        }
    }

    /**
     * Export laporan log aktivitas
     */
    private function exportActivityLogReport($activityLogs, $format)
    {
        $data = [
            'activity_logs' => $activityLogs,
            'generated_at' => now(),
            'generated_by' => auth()->user()->name,
        ];

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.exports.activity_log_pdf', $data);
            return $pdf->download('laporan_log_aktivitas_' . now()->format('Y-m-d') . '.pdf');
        } elseif ($format === 'excel') {
            return Excel::download(new \App\Exports\ActivityLogReportExport($activityLogs), 'laporan_log_aktivitas_' . now()->format('Y-m-d') . '.xlsx');
        }
    }

    /**
     * Export laporan aktivitas user
     */
    private function exportUserActivityReport($users, $format)
    {
        $data = [
            'users' => $users,
            'generated_at' => now(),
            'generated_by' => auth()->user()->name,
        ];

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.exports.user_activity_pdf', $data);
            return $pdf->download('laporan_aktivitas_user_' . now()->format('Y-m-d') . '.pdf');
        } elseif ($format === 'excel') {
            return Excel::download(new \App\Exports\UserActivityReportExport($users), 'laporan_aktivitas_user_' . now()->format('Y-m-d') . '.xlsx');
        }
    }

    /**
     * Get item name for activity log
     */
    private function getActivityItemName($log)
    {
        switch($log->model) {
            case 'App\Models\Item':
                $item = Item::find($log->model_id);
                return $item ? $item->name : 'Item #' . $log->model_id;
            case 'App\Models\Category':
                $category = Category::find($log->model_id);
                return $category ? $category->name : 'Category #' . $log->model_id;
            case 'App\Models\Supplier':
                $supplier = Supplier::find($log->model_id);
                return $supplier ? $supplier->name : 'Supplier #' . $log->model_id;
            case 'App\Models\User':
                $user = User::find($log->model_id);
                return $user ? $user->name : 'User #' . $log->model_id;
            default:
                return str_replace('App\\Models\\', '', $log->model) . ' #' . $log->model_id;
        }
    }
}
