<?php

namespace App\Http\Controllers;

use App\Models\GameAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $query = GameAccount::with('images')->where('status', 'listed');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('rank', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->integer('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->integer('max_price'));
        }

        $accounts = $query->latest()->paginate(12)->withQueryString();

        return view('accounts.index', compact('accounts'));
    }

    public function show(GameAccount $gameAccount)
    {
        $isOwnerOrAdmin = auth()->check()
            && (auth()->id() === $gameAccount->seller_id || auth()->user()->isAdmin());

        abort_unless($gameAccount->status === 'listed' || $isOwnerOrAdmin, 404);

        $gameAccount->load('images', 'seller');

        return view('accounts.show', compact('gameAccount'));
    }

    public function create()
    {
        return view('accounts.create');
    }

    public function edit(Request $request, GameAccount $gameAccount)
    {
        $this->ensureCanManage($request, $gameAccount);

        return view('accounts.edit', compact('gameAccount'));
    }

    public function update(Request $request, GameAccount $gameAccount)
    {
        $this->ensureCanManage($request, $gameAccount);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'rank' => 'required|string|max:50',
            'game_login' => 'nullable|string|max:255',
            'price' => 'required|integer|min:10000',
            'whatsapp_number' => 'required|string|max:20',
        ]);

        $data = collect($validated)->except('game_login')->all();
        if (! empty($validated['game_login'])) {
            $data['game_login_encrypted'] = $validated['game_login'];
        }

        // Perubahan iklan perlu ditinjau ulang sebelum kembali tampil di katalog.
        if (! $request->user()->isAdmin()) {
            $data['status'] = 'pending_review';
        }

        $gameAccount->update($data);

        return redirect()->route('accounts.show', $gameAccount)
            ->with('success', 'Data akun berhasil diperbarui dan sedang menunggu review admin.');
    }

    public function destroy(Request $request, GameAccount $gameAccount)
    {
        $this->ensureCanManage($request, $gameAccount);

        DB::transaction(function () use ($gameAccount) {
            foreach ($gameAccount->images as $image) {
                Storage::disk('public')->delete($image->image_path);
            }
            $gameAccount->delete();
        });

        return redirect()->route('accounts.index')
            ->with('success', 'Iklan akun berhasil dihapus.');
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

    private function ensureCanManage(Request $request, GameAccount $gameAccount): void
    {
        abort_unless(
            $request->user()->id === $gameAccount->seller_id || $request->user()->isAdmin(),
            403,
            'Anda tidak dapat mengelola akun ini.'
        );

        abort_if(
            $gameAccount->status === 'sold' || ($gameAccount->reserved_until && $gameAccount->reserved_until->isFuture()),
            422,
            'Akun yang sudah terjual atau sedang direservasi tidak dapat diubah maupun dihapus.'
        );
    }
}
