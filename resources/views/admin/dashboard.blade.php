<x-admin-layout>
    <x-slot name="header">Dashboard</x-slot>

    <div class="grid grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl shadow-sm p-5">
            <p class="text-sm text-gray-500">Pending</p>
            <p class="text-3xl font-bold text-yellow-600">{{ $stats['pending'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5">
            <p class="text-sm text-gray-500">Sudah Dibayar</p>
            <p class="text-3xl font-bold text-blue-600">{{ $stats['paid'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5">
            <p class="text-sm text-gray-500">Sedang Diproses</p>
            <p class="text-3xl font-bold text-indigo-600">{{ $stats['processing'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5">
            <p class="text-sm text-gray-500">Selesai Hari Ini</p>
            <p class="text-3xl font-bold text-green-600">{{ $stats['completed_today'] }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-5">
        <h3 class="font-semibold text-gray-700 mb-4">Pesanan Terbaru</h3>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-500 border-b">
                    <th class="pb-2">Invoice</th>
                    <th class="pb-2">Tipe</th>
                    <th class="pb-2">Total</th>
                    <th class="pb-2">Status</th>
                    <th class="pb-2"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recentOrders as $order)
                    <tr class="border-b last:border-0">
                        <td class="py-2 font-mono">{{ $order->invoice_number }}</td>
                        <td class="py-2 capitalize">{{ $order->order_type }}</td>
                        <td class="py-2">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="py-2">
                            <span class="px-2 py-1 rounded-full text-xs bg-gray-100">{{ $order->status }}</span>
                        </td>
                        <td class="py-2">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="text-indigo-600 hover:underline">Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-admin-layout>
