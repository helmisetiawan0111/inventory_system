<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\StockMovement;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Statistik dasar
        $totalItems = Item::count();
        $totalCategories = Category::count();
        $totalSuppliers = Supplier::count();
        $lowStockItems = Item::whereRaw('current_stock <= min_stock')->count();

        // Stok movements bulan ini
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        $stockInThisMonth = StockMovement::where('type', 'in')
            ->whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->sum('quantity');

        $stockOutThisMonth = StockMovement::where('type', 'out')
            ->whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->sum('quantity');

        // Total nilai inventory
        $totalInventoryValue = Item::sum(\DB::raw('current_stock * price'));

        // Aktivitas terbaru
        $recentActivities = ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Data untuk chart (6 bulan terakhir)
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $chartData[] = [
                'month' => $date->format('M Y'),
                'stock_in' => StockMovement::where('type', 'in')
                    ->whereMonth('date', $date->month)
                    ->whereYear('date', $date->year)
                    ->sum('quantity'),
                'stock_out' => StockMovement::where('type', 'out')
                    ->whereMonth('date', $date->month)
                    ->whereYear('date', $date->year)
                    ->sum('quantity'),
            ];
        }

        return view('dashboard.index', compact(
            'totalItems',
            'totalCategories',
            'totalSuppliers',
            'lowStockItems',
            'stockInThisMonth',
            'stockOutThisMonth',
            'totalInventoryValue',
            'recentActivities',
            'chartData'
        ));
    }
}
