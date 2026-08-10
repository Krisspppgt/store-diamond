<x-admin-layout>
    <x-slot name="header">Kelola Jual-Beli Akun</x-slot>

    <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-5 mb-6">
        <form method="GET" class="flex gap-3">
            <select name="status" class="rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text text-sm" onchange="this.form.submit()">
                <option value="pending_review" {{ request('status', 'pending_review') === 'pending_review' ? 'selected' : '' }}>
                    Menunggu Review
                </option>
                <option value="listed" {{ request('status') === 'listed' ? 'selected' : '' }}>Sudah Tayang</option>
                <option value="sold" {{ request('status') === 'sold' ? 'selected' : '' }}>Terjual</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </form>
    </div>

    <div class="grid grid-cols-3 gap-5">
        @forelse ($accounts as $account)
            <div class="bg-brand-surface rounded-xl border border-brand-surfacelight overflow-hidden">
                @if ($account->images->first())
                    <img src="{{ Storage::url($account->images->first()->image_path) }}"
                         alt="{{ $account->title }}" class="w-full h-40 object-cover">
                @else
                    <div class="w-full h-40 bg-brand-bg flex items-center justify-center text-brand-muted text-sm">
                        Tidak ada gambar
                    </div>
                @endif

                <div class="p-4 space-y-2">
                    <h3 class="font-display font-semibold text-brand-text">{{ $account->title }}</h3>
                    <p class="text-sm text-brand-muted">Rank: {{ $account->rank }}</p>
                    <p class="text-sm font-medium text-brand-text">Rp{{ number_format($account->price, 0, ',', '.') }}</p>
                    <p class="text-xs text-brand-muted">Penjual: {{ $account->seller->name ?? '-' }}</p>

                    @if ($account->status === 'pending_review')
                        <div class="flex gap-2 pt-2">
                            <form method="POST" action="{{ route('admin.accounts.approve', $account->id) }}" class="flex-1">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full bg-green-600 text-white text-sm py-2 rounded-lg">
                                    Setujui
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.accounts.reject', $account->id) }}" class="flex-1">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full bg-red-600 text-white text-sm py-2 rounded-lg">
                                    Tolak
                                </button>
                            </form>
                        </div>
                    @else
                        <span class="inline-block px-2 py-1 rounded-full text-xs bg-brand-surfacelight text-brand-muted capitalize">
                            {{ $account->status }}
                        </span>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center text-brand-muted py-12">
                Tidak ada akun untuk kategori ini.
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $accounts->links() }}
    </div>
</x-admin-layout>