@extends('layouts.app')

@section('title', 'Laporan Berdasarkan Supplier')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Laporan Berdasarkan Supplier</h1>
            <p class="text-gray-600">Ringkasan inventory berdasarkan supplier barang</p>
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
                    <i class="fas fa-truck text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Supplier</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $suppliersWithStats->count() }}</p>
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
                    <p class="text-2xl font-bold text-gray-900">{{ $suppliersWithStats->sum('total_items') }}</p>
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
                    <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($suppliersWithStats->sum('total_value'), 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600 mr-4">
                    <i class="fas fa-exclamation-triangle text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Supplier Bermasalah</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ $suppliersWithStats->filter(function($supplier) { return $supplier['low_stock_items'] > 0 || $supplier['out_of_stock_items'] > 0; })->count() }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Suppliers Table -->
    <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Ringkasan per Supplier</h3>
                <div class="flex items-center space-x-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        <i class="fas fa-truck mr-1"></i>Ringkasan Supplier
                    </span>
                </div>
            </div>
        </div>

        @if($suppliersWithStats->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Supplier</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</th>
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
                    @foreach($suppliersWithStats as $supplierStat)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="text-sm font-medium text-gray-900">{{ $supplierStat['supplier']->name }}</div>
                                <div class="text-sm text-gray-500">{{ $supplierStat['supplier']->address }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                @if($supplierStat['supplier']->phone)
                                <div><i class="fas fa-phone mr-1"></i>{{ $supplierStat['supplier']->phone }}</div>
                                @endif
                                @if($supplierStat['supplier']->email)
                                <div><i class="fas fa-envelope mr-1"></i>{{ $supplierStat['supplier']->email }}</div>
                                @endif
                                @if($supplierStat['supplier']->contact)
                                <div><i class="fas fa-user mr-1"></i>{{ $supplierStat['supplier']->contact }}</div>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-medium text-gray-900">{{ $supplierStat['total_items'] }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-medium text-blue-600">{{ number_format($supplierStat['total_stock'], 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">Rp {{ number_format($supplierStat['total_value'], 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                {{ $supplierStat['healthy_items'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                {{ $supplierStat['low_stock_items'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                {{ $supplierStat['out_of_stock_items'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($supplierStat['out_of_stock_items'] > 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times-circle mr-1"></i>Kritis
                                </span>
                            @elseif($supplierStat['low_stock_items'] > 0)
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
                                <a href="{{ route('suppliers.show', $supplierStat['supplier']) }}" class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-eye mr-1"></i>Lihat
                                </a>
                                @if($supplierStat['low_stock_items'] > 0 || $supplierStat['out_of_stock_items'] > 0)
                                <a href="{{ route('reports.low-stock') }}?supplier_id={{ $supplierStat['supplier']->id }}" class="text-orange-600 hover:text-orange-900">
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
                        <td colspan="3" class="px-6 py-4 text-sm font-medium text-gray-900">TOTAL</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold text-gray-900">{{ $suppliersWithStats->sum('total_items') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold text-blue-600">{{ number_format($suppliersWithStats->sum('total_stock'), 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-gray-900">Rp {{ number_format($suppliersWithStats->sum('total_value'), 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold text-green-600">{{ $suppliersWithStats->sum('healthy_items') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold text-yellow-600">{{ $suppliersWithStats->sum('low_stock_items') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold text-red-600">{{ $suppliersWithStats->sum('out_of_stock_items') }}</span>
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @else
        <div class="px-6 py-8 text-center">
            <div class="flex flex-col items-center">
                <i class="fas fa-truck text-4xl text-gray-400 mb-2"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-1">Belum ada supplier</h3>
                <p class="text-gray-500 mb-4">Buat supplier terlebih dahulu untuk melihat laporan</p>
                <a href="{{ route('suppliers.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                    <i class="fas fa-plus mr-2"></i>Buat Supplier
                </a>
            </div>
        </div>
        @endif
    </div>

    <!-- Supplier Health Overview -->
    @if($suppliersWithStats->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Supplier Health Status -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Status Kesehatan Supplier</h3>
            <div class="space-y-4">
                @php
                    $healthySuppliers = $suppliersWithStats->filter(function($supplier) {
                        return $supplier['low_stock_items'] == 0 && $supplier['out_of_stock_items'] == 0;
                    })->count();
                    $warningSuppliers = $suppliersWithStats->filter(function($supplier) {
                        return $supplier['low_stock_items'] > 0 && $supplier['out_of_stock_items'] == 0;
                    })->count();
                    $criticalSuppliers = $suppliersWithStats->filter(function($supplier) {
                        return $supplier['out_of_stock_items'] > 0;
                    })->count();
                @endphp

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-green-500 rounded mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">Supplier Sehat</span>
                    </div>
                    <span class="text-sm font-bold text-green-600">{{ $healthySuppliers }}</span>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-yellow-500 rounded mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">Perlu Perhatian</span>
                    </div>
                    <span class="text-sm font-bold text-yellow-600">{{ $warningSuppliers }}</span>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-red-500 rounded mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">Supplier Kritis</span>
                    </div>
                    <span class="text-sm font-bold text-red-600">{{ $criticalSuppliers }}</span>
                </div>
            </div>
        </div>

        <!-- Top Suppliers by Value -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Supplier dengan Nilai Tertinggi</h3>
            <div class="space-y-3">
                @foreach($suppliersWithStats->sortByDesc('total_value')->take(5) as $supplier)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="text-sm font-medium text-gray-900 truncate max-w-xs">{{ $supplier['supplier']->name }}</div>
                    </div>
                    <div class="text-sm font-medium text-purple-600">Rp {{ number_format($supplier['total_value'], 0, ',', '.') }}</div>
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
                <h3 class="text-sm font-medium text-gray-900">Laporan Berdasarkan Supplier</h3>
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