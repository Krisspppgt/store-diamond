<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <h2 class="font-display font-semibold text-xl text-brand-text tracking-wide">
                Jual Beli Akun MLBB
            </h2>
            <a href="{{ route('accounts.create') }}" class="bg-brand-cyan text-brand-bg text-sm font-display font-semibold px-4 py-2 rounded-lg hover:opacity-90 text-center sm:text-left">
                + Jual Akun Saya
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4">

            @if (session('success'))
                <div class="bg-green-950/50 border border-green-800 text-green-300 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <form method="GET" action="{{ route('accounts.index') }}" class="mb-6 grid grid-cols-1 gap-3 rounded-xl border border-brand-surfacelight bg-brand-surface p-4 sm:grid-cols-4">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari judul, rank, atau skin..."
                    class="sm:col-span-2 rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text placeholder:text-brand-muted focus:border-brand-cyan focus:ring-brand-cyan">
                <input type="number" name="min_price" value="{{ request('min_price') }}" min="0" placeholder="Harga minimum"
                    class="rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text placeholder:text-brand-muted focus:border-brand-cyan focus:ring-brand-cyan">
                <input type="number" name="max_price" value="{{ request('max_price') }}" min="0" placeholder="Harga maksimum"
                    class="rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text placeholder:text-brand-muted focus:border-brand-cyan focus:ring-brand-cyan">
                <div class="sm:col-span-4 flex gap-3">
                    <button type="submit" class="bg-brand-cyan text-brand-bg text-sm font-display font-semibold px-5 py-2 rounded-lg hover:opacity-90">Cari Akun</button>
                    @if (request()->hasAny(['search', 'min_price', 'max_price']))
                        <a href="{{ route('accounts.index') }}" class="border border-brand-surfacelight text-brand-muted text-sm font-medium px-5 py-2 rounded-lg hover:text-brand-text">Reset</a>
                    @endif
                </div>
            </form>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse ($accounts as $account)
                    <a href="{{ route('accounts.show', $account->id) }}"
                       class="bg-brand-surface rounded-xl border border-brand-surfacelight overflow-hidden hover:border-brand-cyan transition">
                        @if ($account->images->first())
                            <img src="{{ Storage::url($account->images->first()->image_path) }}"
                                 alt="{{ $account->title }}"
                                 class="w-full h-40 object-cover">
                        @else
                            <div class="w-full h-40 bg-brand-bg flex items-center justify-center text-brand-muted text-sm">
                                Tidak ada gambar
                            </div>
                        @endif

                        <div class="p-4">
                            <h3 class="font-display font-semibold text-brand-text text-sm truncate">{{ $account->title }}</h3>
                            <p class="text-xs text-brand-muted mt-1">Rank: {{ $account->rank }}</p>
                            <p class="font-display font-semibold text-brand-cyan mt-2">
                                Rp{{ number_format($account->price, 0, ',', '.') }}
                            </p>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center text-brand-muted py-12">
                        {{ request()->hasAny(['search', 'min_price', 'max_price']) ? 'Akun yang sesuai tidak ditemukan.' : 'Belum ada akun yang dijual saat ini.' }}
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $accounts->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
