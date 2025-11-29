<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Barcode - {{ now()->format('d/m/Y H:i') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <style>
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
            .page-break { page-break-before: always; }
        }
        .barcode-item {
            break-inside: avoid;
            margin-bottom: 10px;
        }
    </style>
</head>
<body class="bg-white p-4">
    <!-- Print Controls -->
    <div class="no-print mb-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-900">Cetak Barcode</h1>
        <div class="space-x-2">
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                <i class="fas fa-print mr-2"></i>Cetak
            </button>
            <button onclick="window.close()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium">
                <i class="fas fa-times mr-2"></i>Tutup
            </button>
        </div>
    </div>

    <!-- Barcode Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
        @foreach($items as $item)
        <div class="barcode-item bg-white border border-gray-300 rounded-lg p-3 text-center">
            <!-- Item Image (optional) -->
            @if($item->image)
            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-12 h-12 mx-auto mb-2 object-cover rounded">
            @endif

            <!-- Barcode SVG -->
            <svg class="barcode-svg w-full h-16 mx-auto mb-2" data-barcode="{{ $item->barcode ?: $item->code }}"></svg>

            <!-- Item Information -->
            <div class="text-xs">
                <div class="font-bold text-gray-900 truncate">{{ $item->name }}</div>
                <div class="text-gray-600">{{ $item->code }}</div>
                <div class="text-gray-500">{{ $item->category->name }}</div>
                <div class="font-medium text-gray-800">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Print Information -->
    <div class="no-print mt-8 p-4 bg-gray-50 rounded-lg">
        <h3 class="text-lg font-medium text-gray-900 mb-2">Informasi Cetak</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
            <div>
                <span class="text-gray-600">Jumlah Barcode:</span>
                <span class="font-medium text-gray-900">{{ $items->count() }}</span>
            </div>
            <div>
                <span class="text-gray-600">Tanggal Cetak:</span>
                <span class="font-medium text-gray-900">{{ now()->format('d/m/Y H:i') }}</span>
            </div>
            <div>
                <span class="text-gray-600">Operator:</span>
                <span class="font-medium text-gray-900">{{ auth()->user()->name }}</span>
            </div>
            <div>
                <span class="text-gray-600">Format:</span>
                <span class="font-medium text-gray-900">CODE128</span>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Generate barcodes for all items
            document.querySelectorAll('.barcode-svg').forEach(function(svg) {
                const barcodeValue = svg.getAttribute('data-barcode');
                JsBarcode(svg, barcodeValue, {
                    format: "CODE128",
                    width: 1.5,
                    height: 50,
                    displayValue: false,
                    margin: 2,
                    fontSize: 8
                });
            });

            // Auto-print when loaded (optional)
            // Uncomment the line below if you want automatic printing
            // setTimeout(() => window.print(), 1000);
        });
    </script>
</body>
</html>