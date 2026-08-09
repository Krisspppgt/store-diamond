<?php

namespace App\Http\Controllers;

use App\Models\GameAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountController extends Controller
{
    public function index()
    {
        $accounts = GameAccount::with('images')
            ->where('status', 'listed')
            ->latest()
            ->paginate(12);

        return view('accounts.index', compact('accounts'));
    }

    public function show(GameAccount $gameAccount)
    {
        $gameAccount->load('images', 'seller');
        return view('accounts.show', compact('gameAccount'));
    }

    public function create()
    {
        return view('accounts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'rank' => 'required|string|max:50',
            'game_login' => 'required|string|max:255',
            'price' => 'required|integer|min:10000',
            'whatsapp_number' => 'required|string|max:20',
            'images' => 'required|array|min:1|max:5',
            'images.*' => 'image|max:2048',
        ]);

        $account = DB::transaction(function () use ($validated, $request) {
            $account = GameAccount::create([
                'seller_id' => $request->user()->id,
                'whatsapp_number' => $validated['whatsapp_number'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'rank' => $validated['rank'],
                'game_login_encrypted' => $validated['game_login'],
                'price' => $validated['price'],
                'status' => 'pending_review',
            ]);

            foreach ($request->file('images') as $image) {
                $path = $image->store('game-accounts', 'public');
                $account->images()->create(['image_path' => $path]);
            }

            return $account;
        });

        return redirect()->route('accounts.index')
            ->with('success', 'Akun berhasil diajukan, menunggu review admin.');
    }
}
