@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Barang</h1>
            <p class="text-gray-600">Ubah informasi barang {{ $item->name }}</p>
        </div>
        <a href="{{ route('items.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <form method="POST" action="{{ route('items.update', $item) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Barang <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $item->name) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror"
                           placeholder="Masukkan nama barang" required>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                        Kode Barang <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="code" name="code" value="{{ old('code', $item->code) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('code') border-red-500 @enderror"
                           placeholder="ITM000001" required>
                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Category & Supplier -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select id="category_id" name="category_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('category_id') border-red-500 @enderror" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="supplier_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Supplier
                    </label>
                    <select id="supplier_id" name="supplier_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('supplier_id') border-red-500 @enderror">
                        <option value="">Pilih Supplier</option>
                        @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ old('supplier_id', $item->supplier_id) == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('supplier_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Unit & Location -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="unit" class="block text-sm font-medium text-gray-700 mb-2">
                        Satuan <span class="text-red-500">*</span>
                    </label>
                    <select id="unit" name="unit"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('unit') border-red-500 @enderror" required>
                        <option value="Pcs" {{ old('unit', $item->unit) == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                        <option value="Unit" {{ old('unit', $item->unit) == 'Unit' ? 'selected' : '' }}>Unit</option>
                        <option value="Dus" {{ old('unit', $item->unit) == 'Dus' ? 'selected' : '' }}>Dus</option>
                        <option value="Karton" {{ old('unit', $item->unit) == 'Karton' ? 'selected' : '' }}>Karton</option>
                        <option value="Pack" {{ old('unit', $item->unit) == 'Pack' ? 'selected' : '' }}>Pack</option>
                        <option value="Lusin" {{ old('unit', $item->unit) == 'Lusin' ? 'selected' : '' }}>Lusin</option>
                    </select>
                    @error('unit')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700 mb-2">
                        Lokasi Rak
                    </label>
                    <input type="text" id="location" name="location" value="{{ old('location', $item->location) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('location') border-red-500 @enderror"
                           placeholder="Rak A1, B2, dll">
                    @error('location')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Stock Information -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="min_stock" class="block text-sm font-medium text-gray-700 mb-2">
                        Stok Minimum <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="min_stock" name="min_stock" value="{{ old('min_stock', $item->min_stock) }}" min="0"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('min_stock') border-red-500 @enderror"
                           placeholder="0" required>
                    @error('min_stock')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="current_stock" class="block text-sm font-medium text-gray-700 mb-2">
                        Stok Saat Ini <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="current_stock" name="current_stock" value="{{ old('current_stock', $item->current_stock) }}" min="0"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('current_stock') border-red-500 @enderror"
                           placeholder="0" required>
                    @error('current_stock')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                        Harga (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="price" name="price" value="{{ old('price', $item->price) }}" min="0" step="0.01"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('price') border-red-500 @enderror"
                           placeholder="0" required>
                    @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Image Upload -->
            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                    Gambar Barang
                </label>
                @if($item->image)
                <div class="mb-4">
                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-32 h-32 object-cover rounded-lg border">
                </div>
                @endif
                <input type="file" id="image" name="image" accept="image/*"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('image') border-red-500 @enderror">
                <p class="mt-1 text-sm text-gray-500">Format: JPG, PNG, GIF. Maksimal 2MB</p>
                @error('image')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                    Deskripsi
                </label>
                <textarea id="description" name="description" rows="4"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror"
                          placeholder="Deskripsi detail barang">{{ old('description', $item->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Item Statistics -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="text-sm font-medium text-gray-900 mb-2">Informasi Barang</h4>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div>
                        <span class="text-gray-600">Total Stok Masuk:</span>
                        <span class="font-medium text-gray-900">{{ $item->stockMovements()->where('type', 'in')->sum('quantity') }}</span>
                    </div>
                    <div>
                        <span class="text-gray-600">Total Stok Keluar:</span>
                        <span class="font-medium text-gray-900">{{ $item->stockMovements()->where('type', 'out')->sum('quantity') }}</span>
                    </div>
                    <div>
                        <span class="text-gray-600">Nilai Inventory:</span>
                        <span class="font-medium text-gray-900">Rp {{ number_format($item->current_stock * $item->price, 0, ',', '.') }}</span>
                    </div>
                    <div>
                        <span class="text-gray-600">Status Stok:</span>
                        <span class="font-medium {{ $item->current_stock <= $item->min_stock && $item->current_stock > 0 ? 'text-yellow-600' : ($item->current_stock == 0 ? 'text-red-600' : 'text-green-600') }}">
                            {{ $item->getStockStatusAttribute() }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-end space-x-3 pt-6 border-t">
                <a href="{{ route('items.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg font-medium">
                    Batal
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium">
                    <i class="fas fa-save mr-2"></i>Update Barang
                </button>
            </div>
        </form>
    </div>

    <!-- Recent Stock Movements -->
    @if($item->stockMovements->count() > 0)
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Pergerakan Stok Terbaru</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tipe</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($item->stockMovements->take(5) as $movement)
                    <tr>
                        <td class="px-4 py-2 text-sm text-gray-900">{{ $movement->date->format('d/m/Y') }}</td>
                        <td class="px-4 py-2">
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full
                                {{ $movement->type === 'in' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $movement->getTypeLabelAttribute() }}
                            </span>
                        </td>
                        <td class="px-4 py-2 text-sm text-gray-900">{{ $movement->quantity }}</td>
                        <td class="px-4 py-2 text-sm text-gray-900">{{ $movement->user->name }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($item->stockMovements->count() > 5)
        <div class="mt-4 text-center">
            <a href="{{ route('stock.history') }}?item_id={{ $item->id }}" class="text-blue-600 hover:text-blue-800 text-sm">
                Lihat semua pergerakan stok
            </a>
        </div>
        @endif
    </div>
    @endif
</div>

<script>
// Format price input
document.getElementById('price').addEventListener('input', function(e) {
    // Allow decimal input
    let value = e.target.value;
    if (value && !/^\d*\.?\d*$/.test(value)) {
        e.target.value = value.replace(/[^\d.]/g, '');
    }
});

// Image preview
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        // Basic validation
        if (file.size > 2 * 1024 * 1024) { // 2MB
            alert('Ukuran file maksimal 2MB');
            e.target.value = '';
            return;
        }

        if (!file.type.startsWith('image/')) {
            alert('File harus berupa gambar');
            e.target.value = '';
            return;
        }
    }
});
</script>
@endsection