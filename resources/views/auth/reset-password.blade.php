<x-guest-layout>
    <x-auth-card
        title="Reset Password"
        subtitle="Buat password baru untuk akun KrissStore-mu.">

        <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div>
                <label for="email" class="block text-sm text-brand-muted mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                    class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text placeholder-brand-muted/50 focus:border-brand-cyan focus:ring-brand-cyan"
                    placeholder="nama@email.com">
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
            </div>

            <div>
                <label for="password" class="block text-sm text-brand-muted mb-1.5">Password Baru</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                    class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text placeholder-brand-muted/50 focus:border-brand-cyan focus:ring-brand-cyan"
                    placeholder="Minimal 8 karakter">
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm text-brand-muted mb-1.5">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                    class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text placeholder-brand-muted/50 focus:border-brand-cyan focus:ring-brand-cyan"
                    placeholder="Ulangi password">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400" />
            </div>

            <button type="submit"
                class="w-full bg-brand-cyan text-brand-bg font-display font-semibold text-lg py-3 rounded-lg hover:opacity-90 transition mt-2">
                Simpan Password Baru
            </button>
        </form>
    </x-auth-card>
</x-guest-layout>
