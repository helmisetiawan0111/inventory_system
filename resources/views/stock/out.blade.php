@extends('layouts.app')

@section('title', 'Stok Keluar')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Stok Keluar</h1>
            <p class="text-gray-600">Kurangi stok barang dari inventory</p>
        </div>
        <a href="{{ route('stock.history') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium">
            <i class="fas fa-history mr-2"></i>Riwayat Stok
        </a>
    </div>

    <!-- Stock Out Form -->
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <form method="POST" action="{{ route('stock.out.process') }}" class="space-y-6">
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

                <!-- Customer/Recipient (Optional) -->
                <div>
                    <label for="recipient" class="block text-sm font-medium text-gray-700 mb-2">
                        Penerima/Pelanggan
                    </label>
                    <input type="text" id="recipient" name="recipient"
                           value="{{ old('recipient') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Nama penerima atau pelanggan">
                    @error('recipient')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                    Catatan <span class="text-red-500">*</span>
                </label>
                <textarea id="notes" name="notes" rows="3" required
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                          placeholder="Jelaskan alasan pengeluaran stok">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Item Info Display -->
            <div id="item-info" class="bg-red-50 border border-red-200 rounded-lg p-4 hidden">
                <h4 class="text-sm font-medium text-red-900 mb-2">Informasi Barang</h4>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div>
                        <span class="text-red-700">Kode:</span>
                        <span id="item-code" class="text-red-900 font-medium"></span>
                    </div>
                    <div>
                        <span class="text-red-700">Stok Saat Ini:</span>
                        <span id="current-stock" class="text-red-900 font-medium"></span>
                    </div>
                    <div>
                        <span class="text-red-700">Satuan:</span>
                        <span id="item-unit" class="text-red-900 font-medium"></span>
                    </div>
                    <div>
                        <span class="text-red-700">Stok Setelah:</span>
                        <span id="new-stock" class="text-green-600 font-medium"></span>
                    </div>
                </div>
                <div id="stock-warning" class="mt-2 text-sm text-red-700 hidden">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    <span>Stok tidak mencukupi untuk jumlah yang diminta!</span>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg font-medium">
                    Batal
                </a>
                <button type="submit" id="submit-btn" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg font-medium disabled:opacity-50 disabled:cursor-not-allowed">
                    <i class="fas fa-minus mr-2"></i>Simpan Stok Keluar
                </button>
            </div>
        </form>
    </div>

    <!-- Recent Stock Out Movements -->
    <div class="bg-white rounded-lg shadow-sm border">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Riwayat Stok Keluar Terbaru</h3>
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
                    @foreach(\App\Models\StockMovement::with(['item', 'user'])->where('type', 'out')->latest()->limit(5)->get() as $movement)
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
    const submitBtn = document.getElementById('submit-btn');
    const itemInfo = document.getElementById('item-info');
    const stockWarning = document.getElementById('stock-warning');

    function updateItemInfo() {
        const selectedOption = itemSelect.options[itemSelect.selectedIndex];
        if (selectedOption.value) {
            const code = selectedOption.getAttribute('data-code');
            const currentStock = parseInt(selectedOption.getAttribute('data-current-stock'));
            const unit = selectedOption.getAttribute('data-unit');
            const quantity = parseInt(quantityInput.value) || 0;
            const newStock = currentStock - quantity;

            document.getElementById('item-code').textContent = code;
            document.getElementById('current-stock').textContent = currentStock;
            document.getElementById('item-unit').textContent = unit;
            document.getElementById('new-stock').textContent = newStock;

            itemInfo.classList.remove('hidden');

            // Check if stock is sufficient
            if (quantity > currentStock) {
                stockWarning.classList.remove('hidden');
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                stockWarning.classList.add('hidden');
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        } else {
            itemInfo.classList.add('hidden');
            stockWarning.classList.add('hidden');
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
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