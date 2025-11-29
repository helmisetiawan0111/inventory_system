<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Inventory') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-lg">
            <div class="flex items-center justify-center h-16 bg-blue-600">
                <h1 class="text-white text-xl font-bold">Inventory System</h1>
            </div>

            <nav class="mt-8">
                <div class="px-4">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Menu Utama</p>
                    <div class="mt-4 space-y-2">
                        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600' : '' }}">
                            <i class="fas fa-tachometer-alt mr-3"></i>
                            Dashboard
                        </a>

                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminGudang())
                        <a href="{{ route('items.index') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('items.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                            <i class="fas fa-box mr-3"></i>
                            Barang
                        </a>
                        @endif

                        <a href="{{ route('categories.index') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('categories.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                            <i class="fas fa-tags mr-3"></i>
                            Kategori
                        </a>

                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminGudang())
                        <a href="{{ route('suppliers.index') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('suppliers.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                            <i class="fas fa-truck mr-3"></i>
                            Supplier
                        </a>
                        @endif

                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminGudang())
                        <div class="mt-6">
                            <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Stok</p>
                        </div>
                        <a href="{{ route('stock.in') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('stock.in') ? 'bg-blue-50 text-blue-600' : '' }}">
                            <i class="fas fa-plus-circle mr-3"></i>
                            Stok Masuk
                        </a>
                        <a href="{{ route('stock.out') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('stock.out') ? 'bg-blue-50 text-blue-600' : '' }}">
                            <i class="fas fa-minus-circle mr-3"></i>
                            Stok Keluar
                        </a>
                        <a href="{{ route('stock.history') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('stock.history') ? 'bg-blue-50 text-blue-600' : '' }}">
                            <i class="fas fa-history mr-3"></i>
                            Riwayat Stok
                        </a>
                        @endif

                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminGudang())
                        <a href="{{ route('barcode.index') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('barcode.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                            <i class="fas fa-qrcode mr-3"></i>
                            Barcode
                        </a>
                        @endif

                        <a href="{{ route('reports.index') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('reports.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                            <i class="fas fa-chart-bar mr-3"></i>
                            Laporan
                        </a>

                        @if(auth()->user()->isSuperAdmin())
                        <div class="mt-6">
                            <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Admin</p>
                        </div>
                        <a href="{{ route('users.index') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('users.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                            <i class="fas fa-users mr-3"></i>
                            Manajemen User
                        </a>
                        <a href="{{ route('activity-logs.index') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-100 {{ request()->routeIs('activity-logs.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                            <i class="fas fa-list mr-3"></i>
                            Log Aktivitas
                        </a>
                        @endif
                    </div>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Navbar -->
            <header class="bg-white shadow-sm border-b">
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center">
                        <button class="text-gray-500 focus:outline-none lg:hidden">
                            <i class="fas fa-bars"></i>
                        </button>
                    </div>

                    <div class="flex items-center space-x-4">
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-900">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500">{{ auth()->user()->getRoleLabel() }}</p>
                        </div>

                        <div class="relative">
                            <button class="flex items-center text-gray-500 focus:outline-none" id="user-menu-button">
                                <i class="fas fa-user-circle text-2xl"></i>
                            </button>

                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10 hidden" id="user-menu">
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-user mr-2"></i>Profil
                                </a>
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-cog mr-2"></i>Pengaturan
                                </a>
                                <div class="border-t border-gray-100"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Toggle user menu
        document.getElementById('user-menu-button').addEventListener('click', function() {
            document.getElementById('user-menu').classList.toggle('hidden');
        });

        // Close user menu when clicking outside
        document.addEventListener('click', function(event) {
            const userMenu = document.getElementById('user-menu');
            const userMenuButton = document.getElementById('user-menu-button');

            if (!userMenuButton.contains(event.target) && !userMenu.contains(event.target)) {
                userMenu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>