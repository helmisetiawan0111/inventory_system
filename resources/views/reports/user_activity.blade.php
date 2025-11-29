@extends('layouts.app')

@section('title', 'Laporan Aktivitas User')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Laporan Aktivitas User</h1>
            <p class="text-gray-600">Ringkasan aktivitas pengguna sistem</p>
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

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                    <i class="fas fa-users text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Total User</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalUsers, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                    <i class="fas fa-user-check text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">User Aktif</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($activeUsers, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                    <i class="fas fa-percentage text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Tingkat Aktivitas</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalUsers > 0 ? round(($activeUsers / $totalUsers) * 100, 1) : 0 }}%</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Date Filter -->
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <form method="GET" class="flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Akhir</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Users Activity Table -->
    <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Aktivitas User</h3>
                <div class="flex items-center space-x-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        <i class="fas fa-chart-bar mr-1"></i>User Activity
                    </span>
                </div>
            </div>
        </div>

        @if($users->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Aktivitas</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aktivitas Terakhir</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Breakdown Aksi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($users as $userData)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                                        <span class="text-sm font-medium text-gray-700">{{ substr($userData['user']->name, 0, 1) }}</span>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $userData['user']->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $userData['user']->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($userData['user']->role === 'super_admin') bg-red-100 text-red-800
                                @elseif($userData['user']->role === 'admin_gudang') bg-blue-100 text-blue-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ $userData['user']->getRoleLabel() }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ number_format($userData['total_activities'], 0, ',', '.') }}</div>
                            <div class="text-sm text-gray-500">aktivitas</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($userData['last_activity'])
                            <div class="text-sm text-gray-900">{{ $userData['last_activity']->format('d/m/Y H:i') }}</div>
                            <div class="text-sm text-gray-500">{{ $userData['last_activity']->diffForHumans() }}</div>
                            @else
                            <span class="text-sm text-gray-400">Belum ada aktivitas</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1">
                                @foreach($userData['actions_breakdown'] as $action => $count)
                                @php
                                    $actionColors = [
                                        'create' => 'green',
                                        'update' => 'blue',
                                        'delete' => 'red',
                                        'login' => 'purple',
                                        'logout' => 'gray'
                                    ];
                                    $color = $actionColors[$action] ?? 'gray';
                                @endphp
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-{{ $color }}-100 text-{{ $color }}-800">
                                    @switch($action)
                                        @case('create')
                                            <i class="fas fa-plus mr-1"></i>
                                            @break
                                        @case('update')
                                            <i class="fas fa-edit mr-1"></i>
                                            @break
                                        @case('delete')
                                            <i class="fas fa-trash mr-1"></i>
                                            @break
                                        @case('login')
                                            <i class="fas fa-sign-in-alt mr-1"></i>
                                            @break
                                        @case('logout')
                                            <i class="fas fa-sign-out-alt mr-1"></i>
                                            @break
                                    @endswitch
                                    {{ $count }}
                                </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($userData['total_activities'] > 0)
                                @if($userData['last_activity'] && $userData['last_activity']->diffInDays() <= 7)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-circle mr-1"></i>Aktif
                                    </span>
                                @elseif($userData['last_activity'] && $userData['last_activity']->diffInDays() <= 30)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-clock mr-1"></i>Sedang Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        <i class="fas fa-pause mr-1"></i>Tidak Aktif
                                    </span>
                                @endif
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times mr-1"></i>Belum Aktif
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="px-6 py-8 text-center">
            <div class="flex flex-col items-center">
                <i class="fas fa-users text-4xl text-gray-400 mb-2"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-1">Belum ada user</h3>
                <p class="text-gray-500 mb-4">Buat user terlebih dahulu untuk melihat laporan aktivitas</p>
                <a href="{{ route('users.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                    <i class="fas fa-plus mr-2"></i>Buat User
                </a>
            </div>
        </div>
        @endif
    </div>

    <!-- Recent Activities Summary -->
    @if($users->where('total_activities', '>', 0)->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Most Active Users -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">User Paling Aktif</h3>
            <div class="space-y-3">
                @foreach($users->where('total_activities', '>', 0)->take(5) as $userData)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="text-sm font-medium text-gray-900">{{ $userData['user']->name }}</div>
                        <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                            @if($userData['user']->role === 'super_admin') bg-red-100 text-red-800
                            @elseif($userData['user']->role === 'admin_gudang') bg-blue-100 text-blue-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ $userData['user']->getRoleLabel() }}
                        </span>
                    </div>
                    <div class="text-sm font-medium text-blue-600">{{ number_format($userData['total_activities'], 0, ',', '.') }}</div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Activity Distribution -->
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Distribusi Aksi</h3>
            <div class="space-y-3">
                @php
                    $totalAllActivities = $users->sum('total_activities');
                    $actionTotals = [];
                    foreach($users as $userData) {
                        foreach($userData['actions_breakdown'] as $action => $count) {
                            $actionTotals[$action] = ($actionTotals[$action] ?? 0) + $count;
                        }
                    }
                    arsort($actionTotals);
                @endphp

                @foreach(array_slice($actionTotals, 0, 5) as $action => $total)
                @php
                    $actionColors = [
                        'create' => 'green',
                        'update' => 'blue',
                        'delete' => 'red',
                        'login' => 'purple',
                        'logout' => 'gray'
                    ];
                    $color = $actionColors[$action] ?? 'gray';
                @endphp
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-{{ $color }}-500 rounded mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">
                            @switch($action)
                                @case('create') Buat @break
                                @case('update') Update @break
                                @case('delete') Hapus @break
                                @case('login') Login @break
                                @case('logout') Logout @break
                                @default {{ ucfirst($action) }} @break
                            @endswitch
                        </span>
                    </div>
                    <div class="text-sm font-medium text-gray-900">{{ number_format($total, 0, ',', '.') }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Report Footer -->
    <div class="bg-gray-50 rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-medium text-gray-900">Laporan Aktivitas User</h3>
                <p class="text-sm text-gray-600">Dibuat pada {{ now()->format('d F Y, H:i') }}</p>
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