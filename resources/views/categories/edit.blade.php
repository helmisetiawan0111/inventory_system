@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Kategori</h1>
            <p class="text-gray-600">Ubah informasi kategori {{ $category->name }}</p>
        </div>
        <a href="{{ route('categories.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Kategori <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror"
                       placeholder="Masukkan nama kategori" required>
                @error('name')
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
                          placeholder="Masukkan deskripsi kategori (opsional)">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Category Info -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="text-sm font-medium text-gray-900 mb-2">Informasi Kategori</h4>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-600">Jumlah Barang:</span>
                        <span class="font-medium text-gray-900">{{ $category->items_count }} barang</span>
                    </div>
                    <div>
                        <span class="text-gray-600">Dibuat:</span>
                        <span class="font-medium text-gray-900">{{ $category->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-end space-x-3 pt-6 border-t">
                <a href="{{ route('categories.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg font-medium">
                    Batal
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium">
                    <i class="fas fa-save mr-2"></i>Update Kategori
                </button>
            </div>
        </form>
    </div>

    <!-- Items in Category -->
    @if($category->items_count > 0)
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Barang dalam Kategori Ini</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($category->items->take(6) as $item)
            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                @if($item->image)
                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-10 h-10 rounded object-cover mr-3">
                @else
                <div class="w-10 h-10 rounded bg-gray-200 flex items-center justify-center mr-3">
                    <i class="fas fa-box text-xs text-gray-400"></i>
                </div>
                @endif
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate">{{ $item->name }}</p>
                    <p class="text-xs text-gray-500">Stok: {{ $item->current_stock }} {{ $item->unit }}</p>
                </div>
            </div>
            @endforeach
            @if($category->items_count > 6)
            <div class="flex items-center justify-center p-3 bg-gray-50 rounded-lg text-gray-500">
                <span class="text-sm">+{{ $category->items_count - 6 }} barang lainnya</span>
            </div>
            @endif
        </div>
    </div>
    @endif

    <!-- Warning for Deletion -->
    @if($category->items_count > 0)
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-exclamation-triangle text-yellow-400"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-yellow-800">Peringatan</h3>
                <div class="mt-2 text-sm text-yellow-700">
                    <p>Kategori ini memiliki {{ $category->items_count }} barang terkait. Anda tidak dapat menghapus kategori ini sampai semua barang dipindahkan ke kategori lain atau dihapus.</p>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
// Auto-save draft (optional enhancement)
let autoSaveTimeout;
document.querySelector('form').addEventListener('input', function() {
    clearTimeout(autoSaveTimeout);
    autoSaveTimeout = setTimeout(function() {
        // You can implement auto-save functionality here
        console.log('Form changed - auto-save could be implemented');
    }, 2000);
});
</script>
@endsection