@extends('layouts.app')

@section('title', 'Generate Barcode')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            @if($item->image)
            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-16 h-16 rounded object-cover">
            @else
            <div class="w-16 h-16 rounded bg-gray-200 flex items-center justify-center">
                <i class="fas fa-box text-2xl text-gray-400"></i>
            </div>
            @endif
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $item->name }}</h1>
                <p class="text-gray-600">{{ $item->code }} • {{ $item->category->name }}</p>
            </div>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('barcode.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                <i class="fas fa-print mr-2"></i>Cetak
            </button>
        </div>
    </div>

    <!-- Barcode Display -->
    <div class="bg-white rounded-lg shadow-sm border p-8">
        <div class="text-center">
            <h2 class="text-lg font-medium text-gray-900 mb-6">Barcode Barang</h2>

            <!-- Barcode Canvas -->
            <div class="mb-6">
                <svg id="barcode" class="mx-auto"></svg>
            </div>

            <!-- Barcode Text -->
            <div class="mb-4">
                <p class="text-2xl font-mono font-bold text-gray-800">{{ $item->barcode ?: $item->code }}</p>
            </div>

            <!-- Item Information -->
            <div class="bg-gray-50 rounded-lg p-4 max-w-md mx-auto">
                <h3 class="font-medium text-gray-900 mb-2">{{ $item->name }}</h3>
                <div class="text-sm text-gray-600 space-y-1">
                    <p><strong>Kode:</strong> {{ $item->code }}</p>
                    <p><strong>Kategori:</strong> {{ $item->category->name }}</p>
                    @if($item->supplier)
                    <p><strong>Supplier:</strong> {{ $item->supplier->name }}</p>
                    @endif
                    <p><strong>Harga:</strong> Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                    <p><strong>Stok:</strong> {{ $item->current_stock }} {{ $item->unit }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Print Options -->
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Opsi Cetak</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="border rounded-lg p-4 text-center hover:bg-gray-50 cursor-pointer" onclick="printBarcode('small')">
                <i class="fas fa-tag text-2xl text-blue-600 mb-2"></i>
                <h4 class="font-medium text-gray-900">Label Kecil</h4>
                <p class="text-sm text-gray-600">2.5 x 1.5 cm</p>
            </div>
            <div class="border rounded-lg p-4 text-center hover:bg-gray-50 cursor-pointer" onclick="printBarcode('medium')">
                <i class="fas fa-tags text-2xl text-green-600 mb-2"></i>
                <h4 class="font-medium text-gray-900">Label Sedang</h4>
                <p class="text-sm text-gray-600">5 x 3 cm</p>
            </div>
            <div class="border rounded-lg p-4 text-center hover:bg-gray-50 cursor-pointer" onclick="printBarcode('large')">
                <i class="fas fa-print text-2xl text-purple-600 mb-2"></i>
                <h4 class="font-medium text-gray-900">Label Besar</h4>
                <p class="text-sm text-gray-600">7.5 x 5 cm</p>
            </div>
        </div>
    </div>

    <!-- Bulk Actions -->
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Aksi Massal</h3>
        <p class="text-gray-600 mb-4">Generate barcode untuk beberapa barang sekaligus</p>
        <div class="flex space-x-2">
            <a href="{{ route('barcode.bulk') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium">
                <i class="fas fa-list mr-2"></i>Generate Massal
            </a>
            <form method="POST" action="{{ route('barcode.print') }}" class="inline-block">
                @csrf
                <input type="hidden" name="item_ids[]" value="{{ $item->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-medium">
                    <i class="fas fa-print mr-2"></i>Cetak Batch
                </button>
            </form>
        </div>
    </div>

    <!-- Item Details -->
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Detail Barang</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <dt class="text-sm font-medium text-gray-500">Nama Barang</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $item->name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Kode Barang</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $item->code }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Barcode</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $item->barcode ?: 'Belum di-generate' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Kategori</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $item->category->name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Supplier</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $item->supplier->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Satuan</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $item->unit }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Lokasi Rak</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $item->location ?: '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Stok Saat Ini</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $item->current_stock }} {{ $item->unit }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Stok Minimum</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $item->min_stock }} {{ $item->unit }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Harga</dt>
                <dd class="mt-1 text-sm text-gray-900">Rp {{ number_format($item->price, 0, ',', '.') }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Status Stok</dt>
                <dd class="mt-1">
                    <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full
                        @if($item->current_stock <= $item->min_stock && $item->current_stock > 0) bg-yellow-100 text-yellow-800
                        @elseif($item->current_stock == 0) bg-red-100 text-red-800
                        @else bg-green-100 text-green-800 @endif">
                        {{ $item->getStockStatusAttribute() }}
                    </span>
                </dd>
            </div>
        </div>
        @if($item->description)
        <div class="mt-6">
            <dt class="text-sm font-medium text-gray-500">Deskripsi</dt>
            <dd class="mt-1 text-sm text-gray-900">{{ $item->description }}</dd>
        </div>
        @endif
    </div>
</div>

<!-- Print Styles -->
<style media="print">
    @page {
        size: A4;
        margin: 1cm;
    }
    body * {
        visibility: hidden;
    }
    #barcode, #barcode * {
        visibility: visible;
    }
    #barcode {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Generate barcode
    const barcodeValue = '{{ $item->barcode ?: $item->code }}';
    JsBarcode("#barcode", barcodeValue, {
        format: "CODE128",
        width: 2,
        height: 60,
        displayValue: true,
        fontSize: 14,
        margin: 10
    });
});

function printBarcode(size) {
    // Set print size based on selection
    const printStyles = {
        small: 'width: 2.5cm; height: 1.5cm;',
        medium: 'width: 5cm; height: 3cm;',
        large: 'width: 7.5cm; height: 5cm;'
    };

    // Create print window
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
        <head>
            <title>Barcode - {{ $item->name }}</title>
            <style>
                body { font-family: Arial, sans-serif; text-align: center; margin: 20px; }
                .barcode-container { display: inline-block; padding: 10px; border: 1px solid #ccc; margin: 10px; }
                .item-info { font-size: 12px; margin-top: 5px; }
                @media print { body { margin: 0; } }
            </style>
        </head>
        <body>
            <div class="barcode-container" style="${printStyles[size] || printStyles.medium}">
                <svg id="print-barcode"></svg>
                <div class="item-info">
                    <strong>{{ $item->name }}</strong><br>
                    {{ $item->code }}<br>
                    Rp {{ number_format($item->price, 0, ',', '.') }}
                </div>
            </div>
            <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"><\/script>
            <script>
                JsBarcode("#print-barcode", "${barcodeValue}", {
                    format: "CODE128",
                    width: 1.5,
                    height: 40,
                    displayValue: true,
                    fontSize: 10,
                    margin: 5
                });
                window.onload = function() { window.print(); window.close(); }
            </script>
        </body>
        </html>
    `);
    printWindow.document.close();
}
</script>
@endsection