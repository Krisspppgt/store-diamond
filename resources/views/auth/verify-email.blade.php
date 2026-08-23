<x-guest-layout>
    <x-auth-card
        title="Verifikasi Email"
        subtitle="Sebelum lanjut, verifikasi alamat email-mu dengan klik link yang kami kirim.">

        @if (session('status') == 'verification-link-sent')
            <div class="mb-4 text-sm text-brand-cyan bg-brand-cyan/10 border border-brand-cyan/30 rounded-lg px-4 py-3">
                Link verifikasi baru sudah dikirim ke email-mu.
            </div>
        @endif

        <p class="text-sm text-brand-muted mb-6 leading-relaxed">
            Tidak menerima email? Cek folder spam, atau kirim ulang link verifikasi di bawah.
        </p>

        <div class="space-y-4">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit"
                    class="w-full bg-brand-cyan text-brand-bg font-display font-semibold text-lg py-3 rounded-lg hover:opacity-90 transition">
                    Kirim Ulang Email Verifikasi
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full border border-brand-surfacelight text-brand-muted font-medium text-sm py-2.5 rounded-lg hover:text-brand-text hover:border-brand-muted transition">
                    Keluar
                </button>
            </form>
        </div>
    </x-auth-card>
</x-guest-layout>
