<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GameAccount;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $query = GameAccount::with('images')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Default: tampilkan yang masih menunggu review dulu
            $query->where('status', 'pending_review');
        }

        $accounts = $query->paginate(20);

        return view('admin.accounts.index', compact('accounts'));
    }

    public function approve(GameAccount $gameAccount)
    {
        $gameAccount->update(['status' => 'listed']);

        return back()->with('success', 'Akun berhasil disetujui dan sekarang tayang di katalog.');
    }

    public function reject(GameAccount $gameAccount)
    {
        $gameAccount->update(['status' => 'rejected']);

        return back()->with('success', 'Akun ditolak.');
    }
}
