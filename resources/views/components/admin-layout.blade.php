<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - {{ config('app.name', 'KrissStore') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        <aside class="w-64 bg-gray-900 text-white flex-shrink-0">
            <div class="p-5 border-b border-gray-800">
                <h1 class="text-lg font-bold">KrissStore Admin</h1>
            </div>
            <nav class="p-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                   class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600' : 'hover:bg-gray-800' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.orders.index') }}"
                   class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.orders.*') ? 'bg-indigo-600' : 'hover:bg-gray-800' }}">
                    Pesanan
                </a>
                <a href="{{ route('admin.accounts.index') }}"
                   class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.accounts.*') ? 'bg-indigo-600' : 'hover:bg-gray-800' }}">
                    Jual-Beli Akun
                </a>

                <div class="pt-4 mt-4 border-t border-gray-800">
                    <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-sm hover:bg-gray-800">
                        ← Kembali ke Situs
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-sm hover:bg-gray-800">
                            Log Out
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        {{-- Konten Utama --}}
        <div class="flex-1">
            <header class="bg-white shadow-sm px-8 py-4">
                <h2 class="text-lg font-semibold text-gray-800">{{ $header ?? '' }}</h2>
            </header>

            <main class="p-8">
                @if (session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>

    </div>
</body>
</html>
