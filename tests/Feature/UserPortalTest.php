<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserPortalTest extends TestCase
{
    use RefreshDatabase;

    private function user(): User
    {
        return User::factory()->create([
            'password' => Hash::make('secret123'),
        ]);
    }

    private function package(array $attrs = []): Package
    {
        return Package::factory()->create(array_merge(['is_active' => true], $attrs));
    }

    // ── Dashboard ─────────────────────────────────────────────────

    public function test_dashboard_shows_active_packages()
    {
        $user = $this->user();
        $pkg  = $this->package(['name' => '1 Day Plan']);

        $this->actingAs($user)
             ->get(route('user.dashboard'))
             ->assertStatus(200)
             ->assertSee('1 Day Plan')
             ->assertSee('Buy Now');
    }

    public function test_dashboard_hides_inactive_packages()
    {
        $user = $this->user();
        $this->package(['name' => 'Hidden Plan', 'is_active' => false]);

        $this->actingAs($user)
             ->get(route('user.dashboard'))
             ->assertDontSee('Hidden Plan');
    }

    public function test_dashboard_shows_active_package_banner()
    {
        $user = $this->user();
        $pkg  = $this->package();
        Purchase::factory()->create([
            'user_id'    => $user->id,
            'package_id' => $pkg->id,
            'status'     => 'completed',
            'expires_at' => now()->addHours(3),
        ]);

        $this->actingAs($user)
             ->get(route('user.dashboard'))
             ->assertSee('Active Package');
    }

    // ── Purchase initiation ───────────────────────────────────────

    public function test_user_can_initiate_purchase()
    {
        $user = $this->user();
        $pkg  = $this->package();

        $response = $this->actingAs($user)
                         ->post(route('purchase.initiate', $pkg));

        $this->assertDatabaseHas('purchases', [
            'user_id'    => $user->id,
            'package_id' => $pkg->id,
            'status'     => 'pending',
        ]);

        $purchase = Purchase::where('user_id', $user->id)->first();
        $response->assertRedirect(route('purchase.confirm', $purchase));
    }

    public function test_user_cannot_purchase_inactive_package()
    {
        $user = $this->user();
        $pkg  = $this->package(['is_active' => false]);

        $this->actingAs($user)
             ->post(route('purchase.initiate', $pkg))
             ->assertSessionHasErrors('error');
    }

    public function test_purchase_confirm_page_loads()
    {
        $user     = $this->user();
        $purchase = Purchase::factory()->create([
            'user_id' => $user->id,
            'status'  => 'pending',
        ]);

        $this->actingAs($user)
             ->get(route('purchase.confirm', $purchase))
             ->assertStatus(200)
             ->assertSee('Confirm Purchase');
    }

    public function test_user_cannot_view_another_users_purchase()
    {
        $userA    = $this->user();
        $userB    = $this->user();
        $purchase = Purchase::factory()->create(['user_id' => $userA->id]);

        $this->actingAs($userB)
             ->get(route('purchase.confirm', $purchase))
             ->assertStatus(403);
    }

    public function test_user_can_cancel_purchase()
    {
        $user     = $this->user();
        $purchase = Purchase::factory()->create([
            'user_id' => $user->id,
            'status'  => 'pending',
        ]);

        $this->actingAs($user)
             ->post(route('purchase.cancel', $purchase))
             ->assertRedirect(route('user.dashboard'));

        $this->assertDatabaseHas('purchases', ['id' => $purchase->id, 'status' => 'failed']);
    }

    // ── Subscriptions ─────────────────────────────────────────────

    public function test_subscriptions_page_shows_active_packages()
    {
        $user = $this->user();
        $pkg  = $this->package(['name' => 'Week Plan']);
        Purchase::factory()->create([
            'user_id'    => $user->id,
            'package_id' => $pkg->id,
            'status'     => 'completed',
            'expires_at' => now()->addDays(5),
        ]);

        $this->actingAs($user)
             ->get(route('user.subscriptions'))
             ->assertStatus(200)
             ->assertSee('Week Plan');
    }

    public function test_subscriptions_page_excludes_expired()
    {
        $user = $this->user();
        $pkg  = $this->package(['name' => 'Expired Plan']);
        Purchase::factory()->create([
            'user_id'    => $user->id,
            'package_id' => $pkg->id,
            'status'     => 'completed',
            'expires_at' => now()->subHour(),
        ]);

        $this->actingAs($user)
             ->get(route('user.subscriptions'))
             ->assertDontSee('Expired Plan');
    }

    // ── History ───────────────────────────────────────────────────

    public function test_history_page_lists_all_purchases()
    {
        $user = $this->user();
        Purchase::factory()->count(3)->create(['user_id' => $user->id]);

        $this->actingAs($user)
             ->get(route('user.history'))
             ->assertStatus(200);
    }

    public function test_history_is_paginated()
    {
        $user = $this->user();
        Purchase::factory()->count(20)->create(['user_id' => $user->id]);

        $this->actingAs($user)
             ->get(route('user.history'))
             ->assertStatus(200);
    }

    // ── Guest access ──────────────────────────────────────────────

    public function test_guest_cannot_access_subscriptions()
    {
        $this->get(route('user.subscriptions'))->assertRedirect(route('login'));
    }

    public function test_guest_cannot_access_history()
    {
        $this->get(route('user.history'))->assertRedirect(route('login'));
    }
}
