@extends('layouts.app')

@section('title', 'Laporan Berdasarkan Kategori')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Laporan Berdasarkan Kategori</h1>
            <p class="text-gray-600">Ringkasan inventory berdasarkan kategori barang</p>
        </div>
        <div class="flex space-x-2">
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                <i class="fas fa-print mr-2"></i>Cetak
            </button>
            <a href="{{ route('reports.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                    <i class="fas fa-tags text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Kategori</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $categoriesWithStats->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                    <i class="fas fa-boxes text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Barang</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $categoriesWithStats->sum('total_items') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                    <i class="fas fa-dollar-sign text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Nilai Inventory</p>
                    <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($categoriesWithStats->sum('total_value'), 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600 mr-4">
                    <i class="fas fa-exclamation-triangle text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Kategori Bermasalah</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ $categoriesWithStats->filter(function($cat) { return $cat['low_stock_items'] > 0 || $cat['out_of_stock_items'] > 0; })->count() }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Ringkasan per Kategori</h3>
                <div class="flex items-center space-x-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        <i class="fas fa-chart-pie mr-1"></i>Ringkasan Kategori
                    </span>
                </div>
            </div>
        </div>

        @if($categoriesWithStats->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Barang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Stok</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Nilai</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Sehat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Rendah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Habis</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($categoriesWithStats as $categoryStat)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="text-sm font-medium text-gray-900">{{ $categoryStat['category']->name }}</div>
                                <div class="text-sm text-gray-500">{{ $categoryStat['category']->description }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-medium text-gray-900">{{ $categoryStat['total_items'] }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-medium text-blue-600">{{ number_format($categoryStat['total_stock'], 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">Rp {{ number_format($categoryStat['total_value'], 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                {{ $categoryStat['healthy_items'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                {{ $categoryStat['low_stock_items'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                {{ $categoryStat['out_of_stock_items'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($categoryStat['out_of_stock_items'] > 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times-circle mr-1"></i>Kritis
                                </span>
                            @elseif($categoryStat['low_stock_items'] > 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>Perhatian
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>Sehat
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('categories.show', $categoryStat['category']) }}" class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-eye mr-1"></i>Lihat
                                </a>
                                @if($categoryStat['low_stock_items'] > 0 || $categoryStat['out_of_stock_items'] > 0)
                                <a href="{{ route('reports.low-stock') }}?category_id={{ $categoryStat['category']->id }}" class="text-orange-600 hover:text-orange-900">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>Periksa
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="2" class="px-6 py-4 text-sm font-medium text-gray-900">TOTAL</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold text-gray-900">{{ $categoriesWithStats->sum('total_items') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold text-blue-600">{{ number_format($categoriesWithStats->sum('total_stock'), 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-gray-900">Rp {{ number_format($categoriesWithStats->sum('total_value'), 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold text-green-600">{{ $categoriesWithStats->sum('healthy_items') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold text-yellow-600">{{ $categoriesWithStats->sum('low_stock_items') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold text-red-600">{{ $categoriesWithStats->sum('out_of_stock_items') }}</span>
                        </td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @else
        <div class="px-6 py-8 text-center">
            <div class="flex flex-col items-center">
                <i class="fas fa-tags text-4xl text-gray-400 mb-2"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-1">Belum ada kategori</h3>
                <p class="text-gray-500 mb-4">Buat kategori terlebih dahulu untuk melihat laporan</p>
                <a href="{{ route('categories.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                    <i class="fas fa-plus mr-2"></i>Buat Kategori
                </a>
            </div>
        </div>
        @endif
    </div>

    <!-- Category Health Overview -->
    @if($categoriesWithStats->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Category Health Status -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Status Kesehatan Kategori</h3>
            <div class="space-y-4">
                @php
                    $healthyCategories = $categoriesWithStats->filter(function($cat) {
                        return $cat['low_stock_items'] == 0 && $cat['out_of_stock_items'] == 0;
                    })->count();
                    $warningCategories = $categoriesWithStats->filter(function($cat) {
                        return $cat['low_stock_items'] > 0 && $cat['out_of_stock_items'] == 0;
                    })->count();
                    $criticalCategories = $categoriesWithStats->filter(function($cat) {
                        return $cat['out_of_stock_items'] > 0;
                    })->count();
                @endphp

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-green-500 rounded mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">Kategori Sehat</span>
                    </div>
                    <span class="text-sm font-bold text-green-600">{{ $healthyCategories }}</span>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-yellow-500 rounded mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">Perlu Perhatian</span>
                    </div>
                    <span class="text-sm font-bold text-yellow-600">{{ $warningCategories }}</span>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-red-500 rounded mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">Kategori Kritis</span>
                    </div>
                    <span class="text-sm font-bold text-red-600">{{ $criticalCategories }}</span>
                </div>
            </div>
        </div>

        <!-- Top Categories by Value -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Kategori dengan Nilai Tertinggi</h3>
            <div class="space-y-3">
                @foreach($categoriesWithStats->sortByDesc('total_value')->take(5) as $category)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="text-sm font-medium text-gray-900 truncate max-w-xs">{{ $category['category']->name }}</div>
                    </div>
                    <div class="text-sm font-medium text-purple-600">Rp {{ number_format($category['total_value'], 0, ',', '.') }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Report Footer -->
    <div class="bg-gray-50 rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-medium text-gray-900">Laporan Berdasarkan Kategori</h3>
                <p class="text-sm text-gray-600">Dibuat pada {{ now()->format('d F Y, H:i') }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-600">Operator: {{ auth()->user()->name }}</p>
                <p class="text-sm text-gray-600">Role: {{ auth()->user()->getRoleLabel() }}</p>
            </div>
        </div>
    </div>
</div>

<script>
// Print styles
const printStyles = `
    @media print {
        body { font-size: 12px; }
        .no-print { display: none; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f5f5f5; }
    }
`;

const style = document.createElement('style');
style.textContent = printStyles;
document.head.appendChild(style);
</script>
@endsection