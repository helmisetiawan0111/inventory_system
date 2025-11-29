@extends('layouts.app')

@section('title', 'Laporan Performa Supplier')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Laporan Performa Supplier</h1>
            <p class="text-gray-600">Analisis performa supplier berdasarkan turnover rate dan kesehatan stok</p>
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
        <h3 class="text-lg font-medium text-gray-900 mb-4">Filter Periode Analisis</h3>
        <form method="GET" action="{{ route('reports.supplier-performance') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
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
            <strong>Periode Analisis:</strong> {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                    <i class="fas fa-truck text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Supplier</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $suppliersWithPerformance->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                    <i class="fas fa-trophy text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Grade A</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $suppliersWithPerformance->where('performance_grade', 'A')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                    <i class="fas fa-medal text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Grade B</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $suppliersWithPerformance->where('performance_grade', 'B')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600 mr-4">
                    <i class="fas fa-award text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Grade C</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $suppliersWithPerformance->where('performance_grade', 'C')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">
                    <i class="fas fa-exclamation-triangle text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Grade D</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $suppliersWithPerformance->where('performance_grade', 'D')->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Suppliers Performance Table -->
    <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Analisis Performa Supplier</h3>
                <div class="flex items-center space-x-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        <i class="fas fa-chart-line mr-1"></i>Performa Supplier
                    </span>
                </div>
            </div>
        </div>

        @if($suppliersWithPerformance->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Supplier</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Barang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Stok</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Nilai</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Masuk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Keluar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Turnover Rate</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Skor Performa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($suppliersWithPerformance as $supplierPerf)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="text-sm font-medium text-gray-900">{{ $supplierPerf['supplier']->name }}</div>
                                <div class="text-sm text-gray-500">{{ $supplierPerf['supplier']->contact }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-medium text-gray-900">{{ $supplierPerf['total_items'] }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-medium text-blue-600">{{ number_format($supplierPerf['total_stock'], 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">Rp {{ number_format($supplierPerf['total_value'], 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-green-600">
                                <div>{{ number_format($supplierPerf['stock_in_quantity'], 0, ',', '.') }}</div>
                                <div class="text-xs">Rp {{ number_format($supplierPerf['stock_in_value'], 0, ',', '.') }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-red-600">
                                <div>{{ number_format($supplierPerf['stock_out_quantity'], 0, ',', '.') }}</div>
                                <div class="text-xs">Rp {{ number_format($supplierPerf['stock_out_value'], 0, ',', '.') }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-medium text-purple-600">{{ number_format($supplierPerf['turnover_rate'], 1, ',', '.') }}%</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-medium text-gray-900">{{ number_format($supplierPerf['performance_score'], 1, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($supplierPerf['performance_grade'] === 'A')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-star mr-1"></i>A - Excellent
                                </span>
                            @elseif($supplierPerf['performance_grade'] === 'B')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-medal mr-1"></i>B - Good
                                </span>
                            @elseif($supplierPerf['performance_grade'] === 'C')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-award mr-1"></i>C - Average
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>D - Poor
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('suppliers.show', $supplierPerf['supplier']) }}" class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-eye mr-1"></i>Lihat
                                </a>
                                @if($supplierPerf['performance_grade'] === 'D')
                                <a href="{{ route('suppliers.edit', $supplierPerf['supplier']) }}" class="text-orange-600 hover:text-orange-900">
                                    <i class="fas fa-edit mr-1"></i>Evaluasi
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="px-6 py-8 text-center">
            <div class="flex flex-col items-center">
                <i class="fas fa-truck text-4xl text-gray-400 mb-2"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-1">Belum ada supplier</h3>
                <p class="text-gray-500 mb-4">Buat supplier terlebih dahulu untuk melihat laporan performa</p>
                <a href="{{ route('suppliers.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                    <i class="fas fa-plus mr-2"></i>Buat Supplier
                </a>
            </div>
        </div>
        @endif
    </div>

    <!-- Performance Analysis -->
    @if($suppliersWithPerformance->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Performance Distribution -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Distribusi Grade Performa</h3>
            <div class="space-y-4">
                @php
                    $gradeA = $suppliersWithPerformance->where('performance_grade', 'A')->count();
                    $gradeB = $suppliersWithPerformance->where('performance_grade', 'B')->count();
                    $gradeC = $suppliersWithPerformance->where('performance_grade', 'C')->count();
                    $gradeD = $suppliersWithPerformance->where('performance_grade', 'D')->count();
                    $total = $suppliersWithPerformance->count();
                @endphp

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-green-500 rounded mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">Grade A (Excellent)</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-sm font-bold text-green-600">{{ $gradeA }}</span>
                        <span class="text-xs text-gray-500">({{ $total > 0 ? round(($gradeA / $total) * 100, 1) : 0 }}%)</span>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-blue-500 rounded mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">Grade B (Good)</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-sm font-bold text-blue-600">{{ $gradeB }}</span>
                        <span class="text-xs text-gray-500">({{ $total > 0 ? round(($gradeB / $total) * 100, 1) : 0 }}%)</span>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-yellow-500 rounded mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">Grade C (Average)</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-sm font-bold text-yellow-600">{{ $gradeC }}</span>
                        <span class="text-xs text-gray-500">({{ $total > 0 ? round(($gradeC / $total) * 100, 1) : 0 }}%)</span>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-red-500 rounded mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">Grade D (Poor)</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-sm font-bold text-red-600">{{ $gradeD }}</span>
                        <span class="text-xs text-gray-500">({{ $total > 0 ? round(($gradeD / $total) * 100, 1) : 0 }}%)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Performing Suppliers -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Supplier Terbaik</h3>
            <div class="space-y-3">
                @foreach($suppliersWithPerformance->sortByDesc('performance_score')->take(5) as $supplier)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="text-sm font-medium text-gray-900 truncate max-w-xs">{{ $supplier['supplier']->name }}</div>
                        <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                            @if($supplier['performance_grade'] === 'A') bg-green-100 text-green-800
                            @elseif($supplier['performance_grade'] === 'B') bg-blue-100 text-blue-800
                            @elseif($supplier['performance_grade'] === 'C') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ $supplier['performance_grade'] }}
                        </span>
                    </div>
                    <div class="text-sm font-medium text-purple-600">{{ number_format($supplier['performance_score'], 1, ',', '.') }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Performance Insights -->
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Insights Performa</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="text-2xl font-bold text-green-600">{{ $suppliersWithPerformance->avg('turnover_rate') ? number_format($suppliersWithPerformance->avg('turnover_rate'), 1, ',', '.') : 0 }}%</div>
                <div class="text-sm text-gray-600">Rata-rata Turnover Rate</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-blue-600">{{ number_format($suppliersWithPerformance->avg('performance_score'), 1, ',', '.') }}</div>
                <div class="text-sm text-gray-600">Rata-rata Skor Performa</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-purple-600">{{ $suppliersWithPerformance->where('performance_grade', 'A')->count() }}</div>
                <div class="text-sm text-gray-600">Supplier Excellent</div>
            </div>
        </div>
    </div>
    @endif

    <!-- Report Footer -->
    <div class="bg-gray-50 rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-medium text-gray-900">Laporan Performa Supplier</h3>
                <p class="text-sm text-gray-600">Dibuat pada {{ now()->format('d F Y, H:i') }}</p>
                <p class="text-sm text-gray-600">Periode Analisis: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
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