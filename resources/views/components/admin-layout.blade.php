<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - {{ config('app.name', 'KrissStore') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=rajdhani:500,600,700|plus-jakarta-sans:400,500,600,700|jetbrains-mono:400,500" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-brand-bg font-sans antialiased">
    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        <aside class="w-64 bg-brand-surface border-r border-brand-surfacelight flex-shrink-0">
            <div class="p-5 border-b border-brand-surfacelight flex items-center gap-2">
                <svg width="22" height="22" viewBox="0 0 32 32" fill="none">
                    <path d="M16 2L28 12L16 30L4 12L16 2Z" fill="#00D9FF" fill-opacity="0.9"/>
                    <path d="M16 2L28 12H4L16 2Z" fill="#FFB800"/>
                    <path d="M4 12H28L16 30L4 12Z" fill="#00D9FF"/>
                </svg>
                <h1 class="font-display font-bold text-brand-text tracking-wide">KRISS<span class="text-brand-gold">ADMIN</span></h1>
            </div>
            <nav class="p-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                   class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.dashboard') ? 'bg-brand-cyan text-brand-bg font-medium' : 'text-brand-muted hover:bg-brand-surfacelight hover:text-brand-text' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.orders.index') }}"
                   class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.orders.*') ? 'bg-brand-cyan text-brand-bg font-medium' : 'text-brand-muted hover:bg-brand-surfacelight hover:text-brand-text' }}">
                    Pesanan
                </a>
                <a href="{{ route('admin.accounts.index') }}"
                   class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.accounts.*') ? 'bg-brand-cyan text-brand-bg font-medium' : 'text-brand-muted hover:bg-brand-surfacelight hover:text-brand-text' }}">
                    Jual-Beli Akun
                </a>

                <div class="pt-4 mt-4 border-t border-brand-surfacelight">
                    <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-sm text-brand-muted hover:bg-brand-surfacelight hover:text-brand-text">
                        ← Kembali ke Situs
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-sm text-brand-muted hover:bg-brand-surfacelight hover:text-brand-text">
                            Log Out
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        {{-- Konten Utama --}}
        <div class="flex-1">
            <header class="bg-brand-surface border-b border-brand-surfacelight px-8 py-4">
                <h2 class="font-display font-semibold text-lg text-brand-text tracking-wide">{{ $header ?? '' }}</h2>
            </header>

            <main class="p-8">
                @if (session('success'))
                    <div class="bg-green-950/50 border border-green-800 text-green-300 px-4 py-3 rounded-lg mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>

    </div>
</body>
</html>