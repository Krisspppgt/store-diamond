<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-display font-semibold text-xl text-brand-text tracking-wide">
                Jual Beli Akun MLBB
            </h2>
            <a href="{{ route('accounts.create') }}" class="bg-brand-cyan text-brand-bg text-sm font-display font-semibold px-4 py-2 rounded-lg hover:opacity-90">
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

            <div class="grid grid-cols-3 gap-5">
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
                    <div class="col-span-3 text-center text-brand-muted py-12">
                        Belum ada akun yang dijual saat ini.
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $accounts->links() }}
            </div>

        </div>
    </div>
</x-app-layout>