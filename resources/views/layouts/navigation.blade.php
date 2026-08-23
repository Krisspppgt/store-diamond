<nav x-data="{ open: false }" class="relative z-50 bg-brand-bg border-b border-brand-surfacelight">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                {{-- Logo --}}
                <div class="shrink-0 flex items-center gap-2">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <svg width="28" height="28" viewBox="0 0 32 32" fill="none">
                            <path d="M16 2L28 12L16 30L4 12L16 2Z" fill="#00D9FF" fill-opacity="0.9"/>
                            <path d="M16 2L28 12H4L16 2Z" fill="#FFB800"/>
                            <path d="M4 12H28L16 30L4 12Z" fill="#00D9FF"/>
                        </svg>
                        <span class="font-display font-bold text-xl text-brand-text tracking-wide">KRISS<span class="text-brand-gold">STORE</span></span>
                    </a>
                </div>

                {{-- Nav Links Desktop --}}
                <div class="hidden space-x-1 sm:-my-px sm:ms-10 sm:flex items-center">
                    <a href="{{ route('topup.create') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('topup.*') ? 'text-brand-cyan bg-brand-surface' : 'text-brand-muted hover:text-brand-text' }}">
                        Top Up
                    </a>
                    <a href="{{ route('joki.create') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('joki.*') ? 'text-brand-cyan bg-brand-surface' : 'text-brand-muted hover:text-brand-text' }}">
                        Jasa Joki
                    </a>
                    <a href="{{ route('accounts.index') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('accounts.*') ? 'text-brand-cyan bg-brand-surface' : 'text-brand-muted hover:text-brand-text' }}">
                        Jual Akun
                    </a>
                    <a href="{{ route('calculator.index') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('calculator.*') ? 'text-brand-cyan bg-brand-surface' : 'text-brand-muted hover:text-brand-text' }}">
                        Kalkulator
                    </a>
                </div>
            </div>

            {{-- Profile Dropdown --}}
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-xs font-medium text-brand-gold border border-brand-gold rounded-lg px-3 py-1.5 mr-3 hover:bg-brand-gold hover:text-brand-bg transition">
                            Panel Admin
                        </a>
                    @endif

                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="flex items-center text-sm font-medium text-brand-text hover:text-brand-cyan transition">
                                {{ Auth::user()->name }}
                                <svg class="ms-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('dashboard')">{{ __('Dashboard') }}</x-dropdown-link>
                            <x-dropdown-link :href="route('order.tracking.form')">Lacak Pesanan</x-dropdown-link>
                            <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-brand-muted hover:text-brand-text">Masuk</a>
                    <a href="{{ route('register') }}" class="ms-4 text-sm font-medium bg-brand-cyan text-brand-bg px-4 py-2 rounded-lg hover:opacity-90">Daftar</a>
                @endauth
            </div>

            {{-- Hamburger Mobile --}}
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="text-brand-muted hover:text-brand-text p-2">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Menu Mobile --}}
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-brand-surfacelight">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <a href="{{ route('topup.create') }}" class="block py-2 text-brand-muted hover:text-brand-text">Top Up</a>
            <a href="{{ route('joki.create') }}" class="block py-2 text-brand-muted hover:text-brand-text">Jasa Joki</a>
            <a href="{{ route('accounts.index') }}" class="block py-2 text-brand-muted hover:text-brand-text">Jual Akun</a>
            <a href="{{ route('calculator.index') }}" class="block py-2 text-brand-muted hover:text-brand-text">Kalkulator</a>
        </div>

        @auth
        <div class="pt-4 pb-4 border-t border-brand-surfacelight px-4">
            <div class="text-brand-text font-medium">{{ Auth::user()->name }}</div>
            <div class="text-sm text-brand-muted">{{ Auth::user()->email }}</div>
            <div class="mt-3 space-y-1">
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block py-2 text-brand-gold">Panel Admin</a>
                @endif
                <a href="{{ route('dashboard') }}" class="block py-2 text-brand-muted hover:text-brand-text">Dashboard</a>
                <a href="{{ route('order.tracking.form') }}" class="block py-2 text-brand-muted hover:text-brand-text">Lacak Pesanan</a>
                <a href="{{ route('profile.edit') }}" class="block py-2 text-brand-muted hover:text-brand-text">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block py-2 text-brand-muted hover:text-brand-text">Log Out</button>
                </form>
            </div>
        </div>
        @else
        <div class="pt-4 pb-4 border-t border-brand-surfacelight px-4 flex gap-3">
            <a href="{{ route('login') }}" class="flex-1 text-center text-sm font-medium text-brand-muted border border-brand-surfacelight py-2.5 rounded-lg hover:text-brand-text hover:border-brand-muted transition">
                Masuk
            </a>
            <a href="{{ route('register') }}" class="flex-1 text-center text-sm font-medium bg-brand-cyan text-brand-bg py-2.5 rounded-lg hover:opacity-90 transition">
                Daftar
            </a>
        </div>
        @endauth
    </div>
</nav>
