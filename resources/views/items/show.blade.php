@extends('layouts.app')

@section('title', 'Detail Barang: ' . $item->name)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('items.index') }}" class="text-gray-600 hover:text-gray-900">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $item->name }}</h1>
                <p class="text-gray-600">Kode: {{ $item->code }}</p>
            </div>
        </div>
        @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminGudang())
        <div class="flex space-x-2">
            <a href="{{ route('items.edit', $item) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <a href="{{ route('items.barcode', $item) }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium">
                <i class="fas fa-qrcode mr-2"></i>Barcode
            </a>
        </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Item Details -->
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Barang</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Image -->
                    <div>
                        @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}"
                             class="w-full h-48 object-cover rounded-lg border">
                        @else
                        <div class="w-full h-48 bg-gray-200 rounded-lg border flex items-center justify-center">
                            <i class="fas fa-box text-4xl text-gray-400"></i>
                        </div>
                        @endif
                    </div>

                    <!-- Details -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Barang</label>
                            <p class="text-gray-900">{{ $item->name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kode</label>
                            <p class="text-gray-900 font-mono">{{ $item->code }}</p>
                        </div>

                        @if($item->barcode)
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Barcode</label>
                            <p class="text-gray-900 font-mono">{{ $item->barcode }}</p>
                        </div>
                        @endif

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kategori</label>
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                                {{ $item->category ? $item->category->name : 'Tidak ada' }}
                            </span>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Supplier</label>
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                {{ $item->supplier ? $item->supplier->name : 'Tidak ada' }}
                            </span>
                        </div>
                    </div>
                </div>

                @if($item->description)
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                    <p class="text-gray-700">{{ $item->description }}</p>
                </div>
                @endif
            </div>

            <!-- Stock Information -->
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Stok</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center p-4 bg-blue-50 rounded-lg">
                        <div class="text-2xl font-bold text-blue-600">{{ $item->current_stock }}</div>
                        <div class="text-sm text-gray-600">Stok Saat Ini</div>
                    </div>

                    <div class="text-center p-4 bg-yellow-50 rounded-lg">
                        <div class="text-2xl font-bold text-yellow-600">{{ $item->min_stock }}</div>
                        <div class="text-sm text-gray-600">Stok Minimum</div>
                    </div>

                    <div class="text-center p-4 bg-green-50 rounded-lg">
                        <div class="text-2xl font-bold text-green-600">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                        <div class="text-sm text-gray-600">Harga</div>
                    </div>

                    <div class="text-center p-4 bg-purple-50 rounded-lg">
                        <div class="text-2xl font-bold text-purple-600">Rp {{ number_format($item->current_stock * $item->price, 0, ',', '.') }}</div>
                        <div class="text-sm text-gray-600">Nilai Total</div>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="flex items-center">
                        <span class="text-sm font-medium text-gray-700 mr-2">Status Stok:</span>
                        <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full
                            @if($item->current_stock <= 0) bg-red-100 text-red-800
                            @elseif($item->isLowStock()) bg-yellow-100 text-yellow-800
                            @else bg-green-100 text-green-800 @endif">
                            {{ $item->stock_status }}
                        </span>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Satuan</label>
                        <p class="text-gray-900">{{ $item->unit }}</p>
                    </div>

                    @if($item->location)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Lokasi</label>
                        <p class="text-gray-900">{{ $item->location }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminGudang())
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Aksi Cepat</h3>
                <div class="space-y-3">
                    <a href="{{ route('stock.in') }}?item={{ $item->id }}" class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium text-center block">
                        <i class="fas fa-plus mr-2"></i>Stok Masuk
                    </a>
                    <a href="{{ route('stock.out') }}?item={{ $item->id }}" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium text-center block">
                        <i class="fas fa-minus mr-2"></i>Stok Keluar
                    </a>
                    <a href="{{ route('barcode.index') }}?item={{ $item->id }}" class="w-full bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium text-center block">
                        <i class="fas fa-qrcode mr-2"></i>Scan Barcode
                    </a>
                </div>
            </div>
            @endif

            <!-- Supplier Information -->
            @if($item->supplier)
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Supplier</h3>
                <div class="space-y-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama</label>
                        <p class="text-gray-900">{{ $item->supplier->name }}</p>
                    </div>

                    @if($item->supplier->contact)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kontak</label>
                        <p class="text-gray-900">{{ $item->supplier->contact }}</p>
                    </div>
                    @endif

                    @if($item->supplier->phone)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Telepon</label>
                        <p class="text-gray-900">{{ $item->supplier->phone }}</p>
                    </div>
                    @endif

                    @if($item->supplier->email)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <p class="text-gray-900">{{ $item->supplier->email }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Recent Stock Movements -->
    <div class="bg-white rounded-lg shadow-sm border">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Riwayat Pergerakan Stok</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Catatan</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($item->stockMovements as $movement)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $movement->date->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full
                                @if($movement->type === 'in') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ $movement->type_label }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $movement->quantity }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $movement->user->name }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            {{ $movement->notes ?: '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-list text-4xl mb-2"></i>
                                <p>Belum ada riwayat pergerakan stok</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection