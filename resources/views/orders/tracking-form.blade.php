<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-brand-text tracking-wide">
            Lacak Pesanan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-md mx-auto px-4">

            <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-6">
                <p class="text-sm text-brand-muted mb-4">
                    Masukkan nomor invoice untuk melihat status pesanan Anda.
                </p>

                @if ($errors->any())
                    <div class="bg-red-950/50 border border-red-800 text-red-300 px-4 py-3 rounded-lg mb-4 text-sm">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('order.tracking') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm text-brand-muted mb-1">Nomor Invoice</label>
                        <input type="text" name="invoice_number" value="{{ old('invoice_number') }}"
                            class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan font-mono"
                            placeholder="KS-20260808-XXXXXX" required>
                    </div>

                    <button type="submit"
                        class="w-full bg-brand-cyan text-brand-bg font-display font-semibold text-lg py-3 rounded-lg hover:opacity-90 transition">
                        Cek Status Pesanan
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>