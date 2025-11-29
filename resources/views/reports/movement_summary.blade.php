@extends('layouts.app')

@section('title', 'Laporan Ringkasan Pergerakan Stok')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Laporan Ringkasan Pergerakan Stok</h1>
            <p class="text-gray-600">Ringkasan perbandingan stok masuk dan keluar per barang</p>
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

    <!-- Date Filter -->
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Filter Periode</h3>
        <form method="GET" action="{{ route('reports.movement-summary') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="start_date" class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                <input type="date" name="start_date" id="start_date" value="{{ $startDate }}"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="end_date" class="block text-sm font-medium text-gray-700">Tanggal Akhir</label>
                <input type="date" name="end_date" id="end_date" value="{{ $endDate }}"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                    <i class="fas fa-filter mr-2"></i>Terapkan Filter
                </button>
            </div>
        </form>
        <div class="mt-4 text-sm text-gray-600">
            <strong>Periode:</strong> {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                    <i class="fas fa-plus-circle text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Stok Masuk</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalStockIn, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">
                    <i class="fas fa-minus-circle text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Stok Keluar</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalStockOut, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                    <i class="fas fa-balance-scale text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Net Movement</p>
                    <p class="text-2xl font-bold text-gray-900 {{ ($totalStockIn - $totalStockOut) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ ($totalStockIn - $totalStockOut) >= 0 ? '+' : '' }}{{ number_format($totalStockIn - $totalStockOut, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                    <i class="fas fa-dollar-sign text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Nilai</p>
                    <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($totalValueIn - $totalValueOut, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Movement Summary Table -->
    <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Ringkasan Pergerakan per Barang</h3>
                <div class="flex items-center space-x-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        <i class="fas fa-chart-line mr-1"></i>Ringkasan Pergerakan
                    </span>
                </div>
            </div>
        </div>

        @if(count($summary) > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Barang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Masuk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Keluar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Net Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai Masuk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai Keluar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Net Value</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($summary as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($item['item']->image)
                                <img class="h-10 w-10 rounded object-cover mr-3" src="{{ asset('storage/' . $item['item']->image) }}" alt="{{ $item['item']->name }}">
                                @else
                                <div class="h-10 w-10 rounded bg-gray-200 flex items-center justify-center mr-3">
                                    <i class="fas fa-box text-xs text-gray-400"></i>
                                </div>
                                @endif
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $item['item']->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $item['item']->code }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $item['item']->category->name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-medium text-green-600">{{ number_format($item['stock_in_quantity'], 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-medium text-red-600">{{ number_format($item['stock_out_quantity'], 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold {{ $item['net_quantity'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $item['net_quantity'] >= 0 ? '+' : '' }}{{ number_format($item['net_quantity'], 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">Rp {{ number_format($item['stock_in_value'], 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">Rp {{ number_format($item['stock_out_value'], 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold {{ $item['net_value'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $item['net_value'] >= 0 ? '+' : '' }}Rp {{ number_format($item['net_value'], 0, ',', '.') }}
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="2" class="px-6 py-4 text-sm font-medium text-gray-900">TOTAL</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold text-green-600">{{ number_format($totalStockIn, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold text-red-600">{{ number_format($totalStockOut, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold {{ ($totalStockIn - $totalStockOut) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ ($totalStockIn - $totalStockOut) >= 0 ? '+' : '' }}{{ number_format($totalStockIn - $totalStockOut, 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-gray-900">Rp {{ number_format($totalValueIn, 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-gray-900">Rp {{ number_format($totalValueOut, 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold {{ ($totalValueIn - $totalValueOut) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ ($totalValueIn - $totalValueOut) >= 0 ? '+' : '' }}Rp {{ number_format($totalValueIn - $totalValueOut, 0, ',', '.') }}
                            </div>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @else
        <div class="px-6 py-8 text-center">
            <div class="flex flex-col items-center">
                <i class="fas fa-chart-line text-4xl text-gray-400 mb-2"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-1">Belum ada data pergerakan stok</h3>
                <p class="text-gray-500 mb-4">Data pergerakan stok akan muncul di sini setelah ada transaksi stok masuk atau keluar</p>
                <a href="{{ route('stock.in') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium mr-2">
                    <i class="fas fa-plus mr-2"></i>Tambah Stok Masuk
                </a>
                <a href="{{ route('stock.out') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium">
                    <i class="fas fa-minus mr-2"></i>Kurangi Stok Keluar
                </a>
            </div>
        </div>
        @endif
    </div>

    <!-- Analysis Section -->
    @if(count($summary) > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Top Items by Stock In -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Barang dengan Stok Masuk Terbanyak</h3>
            <div class="space-y-3">
                @foreach(collect($summary)->sortByDesc('stock_in_quantity')->take(5) as $item)
                @if($item['stock_in_quantity'] > 0)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="text-sm font-medium text-gray-900 truncate max-w-xs">{{ $item['item']->name }}</div>
                    </div>
                    <div class="text-sm font-medium text-green-600">{{ number_format($item['stock_in_quantity'], 0, ',', '.') }}</div>
                </div>
                @endif
                @endforeach
            </div>
        </div>

        <!-- Top Items by Stock Out -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Barang dengan Stok Keluar Terbanyak</h3>
            <div class="space-y-3">
                @foreach(collect($summary)->sortByDesc('stock_out_quantity')->take(5) as $item)
                @if($item['stock_out_quantity'] > 0)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="text-sm font-medium text-gray-900 truncate max-w-xs">{{ $item['item']->name }}</div>
                    </div>
                    <div class="text-sm font-medium text-red-600">{{ number_format($item['stock_out_quantity'], 0, ',', '.') }}</div>
                </div>
                @endif
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Report Footer -->
    <div class="bg-gray-50 rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-medium text-gray-900">Laporan Ringkasan Pergerakan Stok</h3>
                <p class="text-sm text-gray-600">Dibuat pada {{ now()->format('d F Y, H:i') }}</p>
                <p class="text-sm text-gray-600">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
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