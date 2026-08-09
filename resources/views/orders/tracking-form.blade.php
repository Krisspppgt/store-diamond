<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Lacak Pesanan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-md mx-auto px-4">

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <p class="text-sm text-gray-500 mb-4">
                    Masukkan nomor invoice untuk melihat status pesanan Anda.
                </p>

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('order.tracking') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Nomor Invoice</label>
                        <input type="text" name="invoice_number" value="{{ old('invoice_number') }}"
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 font-mono"
                            placeholder="KS-20260808-XXXXXX" required>
                    </div>

                    <button type="submit"
                        class="w-full bg-indigo-600 text-white font-semibold py-3 rounded-lg hover:bg-indigo-700 transition">
                        Cek Status Pesanan
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
