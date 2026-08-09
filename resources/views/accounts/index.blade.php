<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Jual Beli Akun MLBB
            </h2>
            <a href="{{ route('accounts.create') }}" class="bg-indigo-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-indigo-700">
                + Jual Akun Saya
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4">

            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-3 gap-5">
                @forelse ($accounts as $account)
                    <a href="{{ route('accounts.show', $account->id) }}"
                       class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
                        @if ($account->images->first())
                            <img src="{{ Storage::url($account->images->first()->image_path) }}"
                                 alt="{{ $account->title }}"
                                 class="w-full h-40 object-cover">
                        @else
                            <div class="w-full h-40 bg-gray-100 flex items-center justify-center text-gray-400 text-sm">
                                Tidak ada gambar
                            </div>
                        @endif

                        <div class="p-4">
                            <h3 class="font-semibold text-gray-800 text-sm truncate">{{ $account->title }}</h3>
                            <p class="text-xs text-gray-500 mt-1">Rank: {{ $account->rank }}</p>
                            <p class="font-semibold text-indigo-600 mt-2">
                                Rp{{ number_format($account->price, 0, ',', '.') }}
                            </p>
                        </div>
                    </a>
                @empty
                    <div class="col-span-3 text-center text-gray-400 py-12">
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
