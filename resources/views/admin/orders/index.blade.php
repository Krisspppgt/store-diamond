<x-admin-layout>
    <x-slot name="header">Kelola Pesanan</x-slot>

    {{-- Filter --}}
    <div class="bg-white rounded-xl shadow-sm p-5 mb-6">
        <form method="GET" class="flex gap-3">
            <select name="status" class="rounded-lg border-gray-300 text-sm">
                <option value="">Semua Status</option>
                @foreach (['pending', 'paid', 'processing', 'completed', 'expired', 'cancelled', 'failed'] as $status)
                    <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>

            <select name="order_type" class="rounded-lg border-gray-300 text-sm">
                <option value="">Semua Tipe</option>
                @foreach (['topup', 'joki', 'account'] as $type)
                    <option value="{{ $type }}" {{ request('order_type') === $type ? 'selected' : '' }}>
                        {{ ucfirst($type) }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm">
                Filter
            </button>

            @if (request('status') || request('order_type'))
                <a href="{{ route('admin.orders.index') }}" class="text-gray-500 text-sm self-center hover:underline">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Tabel Order --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr class="text-left text-gray-500">
                    <th class="px-5 py-3">Invoice</th>
                    <th class="px-5 py-3">Tipe</th>
                    <th class="px-5 py-3">No. WA</th>
                    <th class="px-5 py-3">Total</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Tanggal</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr class="border-t">
                        <td class="px-5 py-3 font-mono">{{ $order->invoice_number }}</td>
                        <td class="px-5 py-3 capitalize">{{ $order->order_type }}</td>
                        <td class="px-5 py-3">{{ $order->whatsapp_number }}</td>
                        <td class="px-5 py-3">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="px-5 py-3">
                            @php
                                $statusColor = match($order->status) {
                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                    'paid', 'processing' => 'bg-blue-100 text-blue-700',
                                    'completed' => 'bg-green-100 text-green-700',
                                    default => 'bg-red-100 text-red-700',
                                };
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs {{ $statusColor }}">{{ $order->status }}</span>
                        </td>
                        <td class="px-5 py-3 text-gray-500">{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td class="px-5 py-3">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="text-indigo-600 hover:underline">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-gray-400">Belum ada pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
</x-admin-layout>
