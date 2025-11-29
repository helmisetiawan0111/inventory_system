@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Detail User</h1>
            <p class="text-gray-600">Informasi lengkap user {{ $user->name }}</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('users.edit', $user) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <a href="{{ route('users.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- User Profile -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="text-center">
                    <div class="h-24 w-24 rounded-full bg-gray-200 flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-gray-700">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">{{ $user->name }}</h3>
                    <p class="text-gray-600">{{ $user->email }}</p>

                    <div class="mt-4">
                        <span class="inline-flex px-3 py-1 text-sm font-medium rounded-full
                            @if($user->role === 'super_admin') bg-red-100 text-red-800
                            @elseif($user->role === 'admin_gudang') bg-blue-100 text-blue-800
                            @else bg-green-100 text-green-800 @endif">
                            {{ $user->getRoleLabel() }}
                        </span>
                    </div>

                    <div class="mt-4">
                        <span class="inline-flex px-3 py-1 text-sm font-medium rounded-full
                            @if($user->email_verified_at) bg-green-100 text-green-800
                            @else bg-yellow-100 text-yellow-800 @endif">
                            {{ $user->email_verified_at ? 'Email Terverifikasi' : 'Email Belum Verifikasi' }}
                        </span>
                    </div>
                </div>

                <div class="mt-6 border-t pt-6">
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">ID User</dt>
                            <dd class="text-sm text-gray-900">{{ $user->id }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Bergabung</dt>
                            <dd class="text-sm text-gray-900">{{ $user->created_at->format('d F Y, H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Terakhir Update</dt>
                            <dd class="text-sm text-gray-900">{{ $user->updated_at->format('d F Y, H:i') }}</dd>
                        </div>
                        @if($user->email_verified_at)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Email Diverifikasi</dt>
                            <dd class="text-sm text-gray-900">{{ $user->email_verified_at->format('d F Y, H:i') }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>
        </div>

        <!-- Activity Statistics -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Activity Summary -->
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Ringkasan Aktivitas</h3>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-blue-600">{{ $user->activityLogs->count() }}</div>
                        <div class="text-sm text-gray-600">Total Aktivitas</div>
                    </div>

                    <div class="text-center">
                        <div class="text-2xl font-bold text-green-600">{{ $user->activityLogs->where('action', 'create')->count() }}</div>
                        <div class="text-sm text-gray-600">Pembuatan</div>
                    </div>

                    <div class="text-center">
                        <div class="text-2xl font-bold text-blue-600">{{ $user->activityLogs->where('action', 'update')->count() }}</div>
                        <div class="text-sm text-gray-600">Update</div>
                    </div>

                    <div class="text-center">
                        <div class="text-2xl font-bold text-red-600">{{ $user->activityLogs->where('action', 'delete')->count() }}</div>
                        <div class="text-sm text-gray-600">Penghapusan</div>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            @if($user->activityLogs->count() > 0)
            <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Aktivitas Terbaru</h3>
                </div>

                <div class="divide-y divide-gray-200 max-h-96 overflow-y-auto">
                    @foreach($user->activityLogs->take(20) as $activity)
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    @switch($activity->action)
                                        @case('create')
                                            <div class="p-2 rounded-full bg-green-100 text-green-600">
                                                <i class="fas fa-plus text-sm"></i>
                                            </div>
                                            @break
                                        @case('update')
                                            <div class="p-2 rounded-full bg-blue-100 text-blue-600">
                                                <i class="fas fa-edit text-sm"></i>
                                            </div>
                                            @break
                                        @case('delete')
                                            <div class="p-2 rounded-full bg-red-100 text-red-600">
                                                <i class="fas fa-trash text-sm"></i>
                                            </div>
                                            @break
                                        @case('login')
                                            <div class="p-2 rounded-full bg-purple-100 text-purple-600">
                                                <i class="fas fa-sign-in-alt text-sm"></i>
                                            </div>
                                            @break
                                        @case('logout')
                                            <div class="p-2 rounded-full bg-gray-100 text-gray-600">
                                                <i class="fas fa-sign-out-alt text-sm"></i>
                                            </div>
                                            @break
                                        @default
                                            <div class="p-2 rounded-full bg-gray-100 text-gray-600">
                                                <i class="fas fa-info text-sm"></i>
                                            </div>
                                    @endswitch
                                </div>
                                <div class="ml-3 flex-1">
                                    <p class="text-sm font-medium text-gray-900">{{ $activity->description }}</p>
                                    <div class="flex items-center space-x-4 mt-1">
                                        <span class="text-xs text-gray-500">{{ $activity->created_at->format('d/m/Y H:i') }}</span>
                                        <span class="text-xs text-gray-500">{{ $activity->created_at->diffForHumans() }}</span>
                                        <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full bg-gray-100 text-gray-800">
                                            {{ $activity->model }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                @if($user->activityLogs->count() > 20)
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    <p class="text-sm text-gray-600 text-center">
                        Menampilkan 20 aktivitas terbaru dari total {{ $user->activityLogs->count() }} aktivitas.
                    </p>
                </div>
                @endif
            </div>
            @else
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="text-center py-8">
                    <div class="flex flex-col items-center">
                        <i class="fas fa-history text-4xl text-gray-400 mb-2"></i>
                        <h3 class="text-lg font-medium text-gray-900 mb-1">Belum ada aktivitas</h3>
                        <p class="text-gray-500">User ini belum melakukan aktivitas apapun di sistem</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Activity by Model Type -->
            @if($user->activityLogs->count() > 0)
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Aktivitas per Tipe Model</h3>

                <div class="space-y-3">
                    @php
                        $modelStats = $user->activityLogs->groupBy('model')->map(function($activities, $model) {
                            return [
                                'model' => $model,
                                'count' => $activities->count(),
                                'percentage' => round(($activities->count() / $user->activityLogs->count()) * 100, 1)
                            ];
                        })->sortByDesc('count');
                    @endphp

                    @foreach($modelStats as $stat)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="text-sm font-medium text-gray-900">{{ str_replace('App\\Models\\', '', $stat['model']) }}</div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="text-sm text-gray-600">{{ $stat['count'] }} aktivitas</div>
                            <div class="w-16 bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $stat['percentage'] }}%"></div>
                            </div>
                            <div class="text-sm font-medium text-gray-900 w-12 text-right">{{ $stat['percentage'] }}%</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection