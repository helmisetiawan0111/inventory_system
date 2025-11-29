@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg p-6 text-white">
        <h1 class="text-2xl font-bold mb-2">Selamat Datang, {{ auth()->user()->name }}!</h1>
        <p class="text-blue-100">Dashboard Sistem Inventory - {{ auth()->user()->getRoleLabel() }}</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Items -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-box text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Barang</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalItems) }}</p>
                </div>
            </div>
        </div>

        <!-- Total Categories -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-tags text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Kategori</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalCategories) }}</p>
                </div>
            </div>
        </div>

        <!-- Low Stock Items -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-exclamation-triangle text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Stok Rendah</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($lowStockItems) }}</p>
                </div>
            </div>
        </div>

        <!-- Total Suppliers -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-truck text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Supplier</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalSuppliers) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Stock Movements Chart -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Stock Movement Chart -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Pergerakan Stok 6 Bulan Terakhir</h3>
            <canvas id="stockChart" width="400" height="200"></canvas>
        </div>

        <!-- Monthly Summary -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Ringkasan Bulan Ini</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="p-2 rounded-full bg-green-100 text-green-600 mr-3">
                            <i class="fas fa-plus-circle"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Stok Masuk</p>
                            <p class="text-lg font-bold text-gray-900">{{ number_format($stockInThisMonth) }}</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between p-4 bg-red-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="p-2 rounded-full bg-red-100 text-red-600 mr-3">
                            <i class="fas fa-minus-circle"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Stok Keluar</p>
                            <p class="text-lg font-bold text-gray-900">{{ number_format($stockOutThisMonth) }}</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between p-4 bg-blue-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="p-2 rounded-full bg-blue-100 text-blue-600 mr-3">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Nilai Inventory</p>
                            <p class="text-lg font-bold text-gray-900">Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="bg-white rounded-lg shadow-sm border">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Aktivitas Terbaru</h3>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($recentActivities as $activity)
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="p-2 rounded-full bg-gray-100 text-gray-600 mr-3">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $activity->user->name }}</p>
                            <p class="text-sm text-gray-600">{{ $activity->description }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-500">{{ $activity->created_at->diffForHumans() }}</p>
                        <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full
                            @if($activity->action === 'create') bg-green-100 text-green-800
                            @elseif($activity->action === 'update') bg-blue-100 text-blue-800
                            @elseif($activity->action === 'delete') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($activity->action) }}
                        </span>
                    </div>
                </div>
            </div>
            @empty
            <div class="px-6 py-8 text-center text-gray-500">
                <i class="fas fa-list text-4xl mb-2"></i>
                <p>Belum ada aktivitas</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminGudang())
        <a href="{{ route('items.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-lg text-center transition-colors">
            <i class="fas fa-plus-circle text-2xl mb-2 block"></i>
            <span class="font-medium">Tambah Barang</span>
        </a>

        <a href="{{ route('stock.in') }}" class="bg-green-600 hover:bg-green-700 text-white p-4 rounded-lg text-center transition-colors">
            <i class="fas fa-arrow-up text-2xl mb-2 block"></i>
            <span class="font-medium">Stok Masuk</span>
        </a>

        <a href="{{ route('stock.out') }}" class="bg-red-600 hover:bg-red-700 text-white p-4 rounded-lg text-center transition-colors">
            <i class="fas fa-arrow-down text-2xl mb-2 block"></i>
            <span class="font-medium">Stok Keluar</span>
        </a>

        <a href="{{ route('barcode.index') }}" class="bg-purple-600 hover:bg-purple-700 text-white p-4 rounded-lg text-center transition-colors">
            <i class="fas fa-qrcode text-2xl mb-2 block"></i>
            <span class="font-medium">Barcode</span>
        </a>
        @endif

        <a href="{{ route('reports.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white p-4 rounded-lg text-center transition-colors">
            <i class="fas fa-chart-bar text-2xl mb-2 block"></i>
            <span class="font-medium">Laporan</span>
        </a>

        @if(auth()->user()->isSuperAdmin())
        <a href="{{ route('users.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white p-4 rounded-lg text-center transition-colors">
            <i class="fas fa-users text-2xl mb-2 block"></i>
            <span class="font-medium">Manajemen User</span>
        </a>

        <a href="{{ route('activity-logs.index') }}" class="bg-orange-600 hover:bg-orange-700 text-white p-4 rounded-lg text-center transition-colors">
            <i class="fas fa-history text-2xl mb-2 block"></i>
            <span class="font-medium">Log Aktivitas</span>
        </a>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('stockChart').getContext('2d');

    const chartData = @json($chartData);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.map(item => item.month),
            datasets: [{
                label: 'Stok Masuk',
                data: chartData.map(item => item.stock_in),
                borderColor: 'rgb(34, 197, 94)',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                tension: 0.4
            }, {
                label: 'Stok Keluar',
                data: chartData.map(item => item.stock_out),
                borderColor: 'rgb(239, 68, 68)',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>
@endsection