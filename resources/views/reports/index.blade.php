@extends('layouts.app')

@section('title', 'Laporan Sistem')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Laporan Sistem</h1>
            <p class="text-gray-600">Generate berbagai jenis laporan inventory</p>
        </div>
    </div>

    <!-- Report Categories -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Stock Reports -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center mb-4">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                    <i class="fas fa-boxes text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Laporan Stok</h3>
                    <p class="text-sm text-gray-600">Laporan kondisi stok barang</p>
                </div>
            </div>
            <div class="space-y-3">
                <a href="{{ route('reports.stock') }}" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium text-center block">
                    <i class="fas fa-chart-bar mr-2"></i>Laporan Stok Lengkap
                </a>
                <a href="{{ route('reports.low-stock') }}" class="w-full bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg font-medium text-center block">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Barang Stok Rendah
                </a>
                <a href="{{ route('reports.out-of-stock') }}" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium text-center block">
                    <i class="fas fa-times-circle mr-2"></i>Barang Habis
                </a>
            </div>
        </div>

        <!-- Movement Reports -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center mb-4">
                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                    <i class="fas fa-exchange-alt text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Laporan Pergerakan</h3>
                    <p class="text-sm text-gray-600">Riwayat masuk dan keluar stok</p>
                </div>
            </div>
            <div class="space-y-3">
                <a href="{{ route('reports.stock-in') }}" class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium text-center block">
                    <i class="fas fa-arrow-up mr-2"></i>Stok Masuk
                </a>
                <a href="{{ route('reports.stock-out') }}" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium text-center block">
                    <i class="fas fa-arrow-down mr-2"></i>Stok Keluar
                </a>
                <a href="{{ route('reports.movement-summary') }}" class="w-full bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium text-center block">
                    <i class="fas fa-chart-line mr-2"></i>Ringkasan Pergerakan
                </a>
            </div>
        </div>

        <!-- Category Reports -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center mb-4">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                    <i class="fas fa-tags text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Laporan Kategori</h3>
                    <p class="text-sm text-gray-600">Laporan berdasarkan kategori</p>
                </div>
            </div>
            <div class="space-y-3">
                <a href="{{ route('reports.by-category') }}" class="w-full bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium text-center block">
                    <i class="fas fa-list mr-2"></i>Stok per Kategori
                </a>
                <a href="{{ route('reports.category-summary') }}" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-medium text-center block">
                    <i class="fas fa-chart-pie mr-2"></i>Ringkasan Kategori
                </a>
            </div>
        </div>

        <!-- Supplier Reports -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center mb-4">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600 mr-4">
                    <i class="fas fa-truck text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Laporan Supplier</h3>
                    <p class="text-sm text-gray-600">Laporan berdasarkan supplier</p>
                </div>
            </div>
            <div class="space-y-3">
                <a href="{{ route('reports.by-supplier') }}" class="w-full bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg font-medium text-center block">
                    <i class="fas fa-building mr-2"></i>Stok per Supplier
                </a>
                <a href="{{ route('reports.supplier-performance') }}" class="w-full bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg font-medium text-center block">
                    <i class="fas fa-star mr-2"></i>Performa Supplier
                </a>
            </div>
        </div>

        <!-- Financial Reports -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center mb-4">
                <div class="p-3 rounded-full bg-emerald-100 text-emerald-600 mr-4">
                    <i class="fas fa-dollar-sign text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Laporan Keuangan</h3>
                    <p class="text-sm text-gray-600">Nilai inventory dan biaya</p>
                </div>
            </div>
            <div class="space-y-3">
                <a href="{{ route('reports.inventory-value') }}" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium text-center block">
                    <i class="fas fa-money-bill-wave mr-2"></i>Nilai Inventory
                </a>
                <a href="{{ route('reports.cost-analysis') }}" class="w-full bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg font-medium text-center block">
                    <i class="fas fa-calculator mr-2"></i>Analisis Biaya
                </a>
            </div>
        </div>

        <!-- Activity Reports -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center mb-4">
                <div class="p-3 rounded-full bg-gray-100 text-gray-600 mr-4">
                    <i class="fas fa-history text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Laporan Aktivitas</h3>
                    <p class="text-sm text-gray-600">Log aktivitas sistem</p>
                </div>
            </div>
            <div class="space-y-3">
                <a href="{{ route('reports.activity-log') }}" class="w-full bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium text-center block">
                    <i class="fas fa-list-alt mr-2"></i>Log Aktivitas
                </a>
                <a href="{{ route('reports.user-activity') }}" class="w-full bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded-lg font-medium text-center block">
                    <i class="fas fa-users mr-2"></i>Aktivitas User
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Statistik Cepat</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="text-center p-4 bg-blue-50 rounded-lg">
                <div class="text-2xl font-bold text-blue-600">{{ \App\Models\Item::count() }}</div>
                <div class="text-sm text-gray-600">Total Barang</div>
            </div>

            <div class="text-center p-4 bg-green-50 rounded-lg">
                <div class="text-2xl font-bold text-green-600">{{ \App\Models\Category::count() }}</div>
                <div class="text-sm text-gray-600">Kategori</div>
            </div>

            <div class="text-center p-4 bg-yellow-50 rounded-lg">
                <div class="text-2xl font-bold text-yellow-600">{{ \App\Models\Item::whereRaw('current_stock <= min_stock')->count() }}</div>
                <div class="text-sm text-gray-600">Stok Rendah</div>
            </div>

            <div class="text-center p-4 bg-red-50 rounded-lg">
                <div class="text-2xl font-bold text-red-600">{{ \App\Models\Item::where('current_stock', 0)->count() }}</div>
                <div class="text-sm text-gray-600">Stok Habis</div>
            </div>
        </div>
    </div>

    <!-- Export Options -->
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Opsi Export</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="text-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-400 transition-colors cursor-pointer"
                 onclick="exportReport('pdf')">
                <i class="fas fa-file-pdf text-3xl text-red-500 mb-2"></i>
                <div class="font-medium text-gray-900">Export PDF</div>
                <div class="text-sm text-gray-600">Format dokumen</div>
            </div>

            <div class="text-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-green-400 transition-colors cursor-pointer"
                 onclick="exportReport('excel')">
                <i class="fas fa-file-excel text-3xl text-green-500 mb-2"></i>
                <div class="font-medium text-gray-900">Export Excel</div>
                <div class="text-sm text-gray-600">Format spreadsheet</div>
            </div>

            <div class="text-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-gray-400 transition-colors cursor-pointer"
                 onclick="exportReport('csv')">
                <i class="fas fa-file-csv text-3xl text-gray-500 mb-2"></i>
                <div class="font-medium text-gray-900">Export CSV</div>
                <div class="text-sm text-gray-600">Format teks</div>
            </div>
        </div>
    </div>
</div>

<script>
function exportReport(format) {
    // For now, show a message. In a real implementation, this would trigger the appropriate export
    alert(`Export dalam format ${format.toUpperCase()} akan segera diimplementasikan.`);
}

// Add click handlers for report links that might need date ranges
document.addEventListener('DOMContentLoaded', function() {
    // You can add date picker functionality here for reports that need date ranges
    const reportLinks = document.querySelectorAll('a[href*="reports"]');

    reportLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // You can add date range selection here if needed
            // For now, just let the links work normally
        });
    });
});
</script>
@endsection