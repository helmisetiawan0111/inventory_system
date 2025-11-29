@extends('layouts.app')

@section('title', 'Stok Masuk')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Stok Masuk</h1>
            <p class="text-gray-600">Tambah stok barang ke inventory</p>
        </div>
        <a href="{{ route('stock.history') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium">
            <i class="fas fa-history mr-2"></i>Riwayat Stok
        </a>
    </div>

    <!-- Stock In Form -->
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <form method="POST" action="{{ route('stock.in.process') }}" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Item Selection -->
                <div>
                    <label for="item_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Pilih Barang <span class="text-red-500">*</span>
                    </label>
                    <select id="item_id" name="item_id" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih Barang --</option>
                        @foreach($items as $item)
                        <option value="{{ $item->id }}"
                                {{ request('item') == $item->id ? 'selected' : '' }}
                                data-code="{{ $item->code }}"
                                data-current-stock="{{ $item->current_stock }}"
                                data-unit="{{ $item->unit }}">
                            {{ $item->name }} ({{ $item->code }}) - Stok: {{ $item->current_stock }}
                        </option>
                        @endforeach
                    </select>
                    @error('item_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Quantity -->
                <div>
                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">
                        Jumlah <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="quantity" name="quantity" min="1" required
                           value="{{ old('quantity') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Masukkan jumlah">
                    @error('quantity')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date -->
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="date" name="date" required
                           value="{{ old('date', date('Y-m-d')) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Supplier (Optional) -->
                <div>
                    <label for="supplier_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Supplier (Opsional)
                    </label>
                    <select id="supplier_id" name="supplier_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih Supplier --</option>
                        @foreach(\App\Models\Supplier::all() as $supplier)
                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                    Catatan
                </label>
                <textarea id="notes" name="notes" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                          placeholder="Tambahkan catatan jika diperlukan">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Item Info Display -->
            <div id="item-info" class="bg-blue-50 border border-blue-200 rounded-lg p-4 hidden">
                <h4 class="text-sm font-medium text-blue-900 mb-2">Informasi Barang</h4>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div>
                        <span class="text-blue-700">Kode:</span>
                        <span id="item-code" class="text-blue-900 font-medium"></span>
                    </div>
                    <div>
                        <span class="text-blue-700">Stok Saat Ini:</span>
                        <span id="current-stock" class="text-blue-900 font-medium"></span>
                    </div>
                    <div>
                        <span class="text-blue-700">Satuan:</span>
                        <span id="item-unit" class="text-blue-900 font-medium"></span>
                    </div>
                    <div>
                        <span class="text-blue-700">Stok Setelah:</span>
                        <span id="new-stock" class="text-green-600 font-medium"></span>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg font-medium">
                    Batal
                </a>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-medium">
                    <i class="fas fa-plus mr-2"></i>Simpan Stok Masuk
                </button>
            </div>
        </form>
    </div>

    <!-- Recent Stock In Movements -->
    <div class="bg-white rounded-lg shadow-sm border">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Riwayat Stok Masuk Terbaru</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Barang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Catatan</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach(\App\Models\StockMovement::with(['item', 'user'])->where('type', 'in')->latest()->limit(5)->get() as $movement)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $movement->date->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $movement->item->name }}</div>
                            <div class="text-sm text-gray-500">{{ $movement->item->code }}</div>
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
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const itemSelect = document.getElementById('item_id');
    const quantityInput = document.getElementById('quantity');
    const itemInfo = document.getElementById('item-info');

    function updateItemInfo() {
        const selectedOption = itemSelect.options[itemSelect.selectedIndex];
        if (selectedOption.value) {
            const code = selectedOption.getAttribute('data-code');
            const currentStock = parseInt(selectedOption.getAttribute('data-current-stock'));
            const unit = selectedOption.getAttribute('data-unit');
            const quantity = parseInt(quantityInput.value) || 0;
            const newStock = currentStock + quantity;

            document.getElementById('item-code').textContent = code;
            document.getElementById('current-stock').textContent = currentStock;
            document.getElementById('item-unit').textContent = unit;
            document.getElementById('new-stock').textContent = newStock;

            itemInfo.classList.remove('hidden');
        } else {
            itemInfo.classList.add('hidden');
        }
    }

    itemSelect.addEventListener('change', updateItemInfo);
    quantityInput.addEventListener('input', updateItemInfo);

    // Initialize if item is pre-selected
    if (itemSelect.value) {
        updateItemInfo();
    }
});
</script>
@endsection