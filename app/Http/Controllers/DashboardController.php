<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $today = Carbon::now('Asia/Jakarta');
        // Timestamp Laravel tersimpan dalam UTC, sedangkan "hari ini" di dashboard
        // mengikuti WIB. Konversi batas hari WIB ke UTC sebelum dipakai di query.
        $startOfToday = $today->copy()->startOfDay()->utc();
        $endOfToday = $today->copy()->endOfDay()->utc();
        $todayOrders = Order::where('user_id', $userId)
            ->whereBetween('created_at', [$startOfToday, $endOfToday]);

        $stats = [
            'total_transactions' => (clone $todayOrders)->count(),
            'total_sales' => (clone $todayOrders)
                ->whereIn('status', ['paid', 'processing', 'completed'])
                ->sum('total_price'),
            'pending' => (clone $todayOrders)->where('status', 'pending')->count(),
            'processing' => (clone $todayOrders)->whereIn('status', ['paid', 'processing'])->count(),
            'completed' => (clone $todayOrders)->where('status', 'completed')->count(),
            'failed' => (clone $todayOrders)->whereIn('status', ['expired', 'failed', 'cancelled'])->count(),
        ];

        $recentOrders = $todayOrders->latest()->take(8)->get();

        return view('dashboard', compact('stats', 'recentOrders', 'today'));
    }
}
