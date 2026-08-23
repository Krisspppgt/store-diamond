<x-guest-layout>
    <x-auth-card
        title="Konfirmasi Password"
        subtitle="Area aman — masukkan password-mu untuk melanjutkan.">

        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
            @csrf

            <div>
                <label for="password" class="block text-sm text-brand-muted mb-1.5">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text placeholder-brand-muted/50 focus:border-brand-cyan focus:ring-brand-cyan"
                    placeholder="••••••••">
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
            </div>

            <button type="submit"
                class="w-full bg-brand-cyan text-brand-bg font-display font-semibold text-lg py-3 rounded-lg hover:opacity-90 transition">
                Konfirmasi
            </button>
        </form>
    </x-auth-card>
</x-guest-layout>
