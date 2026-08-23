<?php

namespace Tests\Feature;

use App\Models\GameAccount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_unlisted_account_detail_is_not_publicly_accessible(): void
    {
        $account = $this->makeAccount('pending_review');

        $this->actingAs(User::factory()->create())
            ->get(route('accounts.show', $account))
            ->assertNotFound();
    }

    public function test_listed_account_detail_is_publicly_accessible(): void
    {
        $account = $this->makeAccount('listed');

        $this->actingAs(User::factory()->create())
            ->get(route('accounts.show', $account))
            ->assertOk()
            ->assertSee($account->title);
    }

    public function test_purchase_requires_authentication(): void
    {
        $account = $this->makeAccount('listed');

        $this->post(route('accounts.purchase', $account), [
            'whatsapp_number' => '08123456789',
        ])->assertRedirect(route('login'));
    }

    private function makeAccount(string $status): GameAccount
    {
        return GameAccount::create([
            'seller_id' => User::factory()->create()->id,
            'whatsapp_number' => '08123456789',
            'title' => 'Akun MLBB Test',
            'description' => 'Deskripsi akun test.',
            'rank' => 'Mythic',
            'game_login_encrypted' => 'username | password',
            'price' => 100000,
            'status' => $status,
        ]);
    }
}
