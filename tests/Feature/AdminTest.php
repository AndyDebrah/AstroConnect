<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'is_admin' => true,
            'password' => Hash::make('admin123'),
        ]);
    }

    private function regularUser(): User
    {
        return User::factory()->create(['is_admin' => false]);
    }

    private function package(array $attrs = []): Package
    {
        return Package::factory()->create($attrs);
    }

    // ── Access control ────────────────────────────────────────────

    public function test_guest_cannot_access_admin_dashboard()
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_regular_user_cannot_access_admin_dashboard()
    {
        $this->actingAs($this->regularUser())
             ->get(route('admin.dashboard'))
             ->assertStatus(403);
    }

    public function test_admin_can_access_dashboard()
    {
        $this->actingAs($this->admin())
             ->get(route('admin.dashboard'))
             ->assertStatus(200)
             ->assertSee('Dashboard');
    }

    // ── Admin dashboard stats ─────────────────────────────────────

    public function test_dashboard_shows_revenue_stats()
    {
        $admin = $this->admin();
        $user  = $this->regularUser();
        $pkg   = $this->package();

        Purchase::factory()->create([
            'user_id'    => $user->id,
            'package_id' => $pkg->id,
            'status'     => 'completed',
            'amount'     => 20.00,
        ]);

        $this->actingAs($admin)
             ->get(route('admin.dashboard'))
             ->assertStatus(200)
             ->assertSee('20.00');
    }

    // ── Package management ────────────────────────────────────────

    public function test_admin_can_view_packages_list()
    {
        $admin = $this->admin();
        $this->package(['name' => 'Test Package']);

        $this->actingAs($admin)
             ->get(route('admin.packages.index'))
             ->assertStatus(200)
             ->assertSee('Test Package');
    }

    public function test_admin_can_create_package()
    {
        $admin = $this->admin();

        $this->actingAs($admin)
             ->post(route('admin.packages.store'), [
                 'name'        => 'New Plan',
                 'duration'    => '1 Day',
                 'price'       => 5.00,
                 'description' => 'A new plan',
                 'is_active'   => 1,
             ])
             ->assertRedirect(route('admin.packages.index'));

        $this->assertDatabaseHas('packages', ['name' => 'New Plan', 'price' => 5.00]);
    }

    public function test_admin_cannot_create_package_with_missing_fields()
    {
        $this->actingAs($this->admin())
             ->post(route('admin.packages.store'), [])
             ->assertSessionHasErrors(['name', 'duration', 'price']);
    }

    public function test_admin_can_update_package()
    {
        $admin = $this->admin();
        $pkg   = $this->package(['name' => 'Old Name', 'price' => 5.00]);

        $this->actingAs($admin)
             ->put(route('admin.packages.update', $pkg), [
                 'name'     => 'Updated Name',
                 'duration' => '3 Days',
                 'price'    => 10.00,
             ])
             ->assertRedirect(route('admin.packages.index'));

        $this->assertDatabaseHas('packages', ['id' => $pkg->id, 'name' => 'Updated Name', 'price' => 10.00]);
    }

    public function test_admin_can_toggle_package_status()
    {
        $admin = $this->admin();
        $pkg   = $this->package(['is_active' => true]);

        $this->actingAs($admin)
             ->post(route('admin.packages.toggle', $pkg));

        $this->assertDatabaseHas('packages', ['id' => $pkg->id, 'is_active' => false]);
    }

    public function test_admin_can_delete_package_with_no_purchases()
    {
        $admin = $this->admin();
        $pkg   = $this->package();

        $this->actingAs($admin)
             ->delete(route('admin.packages.destroy', $pkg))
             ->assertRedirect(route('admin.packages.index'));

        $this->assertDatabaseMissing('packages', ['id' => $pkg->id]);
    }

    public function test_admin_cannot_delete_package_with_purchases()
    {
        $admin = $this->admin();
        $pkg   = $this->package();
        Purchase::factory()->create(['package_id' => $pkg->id]);

        $this->actingAs($admin)
             ->delete(route('admin.packages.destroy', $pkg))
             ->assertSessionHasErrors('error');

        $this->assertDatabaseHas('packages', ['id' => $pkg->id]);
    }

    // ── Sales ─────────────────────────────────────────────────────

    public function test_admin_can_view_sales()
    {
        $admin = $this->admin();
        $user  = $this->regularUser();
        $pkg   = $this->package();
        Purchase::factory()->create(['user_id' => $user->id, 'package_id' => $pkg->id]);

        $this->actingAs($admin)
             ->get(route('admin.sales'))
             ->assertStatus(200);
    }

    public function test_admin_can_filter_sales_by_status()
    {
        $admin = $this->admin();
        $user  = $this->regularUser();
        $pkg   = $this->package();
        Purchase::factory()->create(['user_id' => $user->id, 'package_id' => $pkg->id, 'status' => 'completed']);
        Purchase::factory()->create(['user_id' => $user->id, 'package_id' => $pkg->id, 'status' => 'failed']);

        $response = $this->actingAs($admin)
                         ->get(route('admin.sales', ['status' => 'completed']));

        // Only the completed record should appear — check by badge class presence/absence
        $response->assertStatus(200)
                 ->assertSee('badge-completed')
                 ->assertDontSee('badge-failed');
    }

    public function test_admin_can_export_sales_csv()
    {
        $admin = $this->admin();
        $user  = $this->regularUser();
        $pkg   = $this->package();
        Purchase::factory()->create([
            'user_id'    => $user->id,
            'package_id' => $pkg->id,
            'status'     => 'completed',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.sales.export'));

        $response->assertStatus(200)
                 ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    // ── Users ─────────────────────────────────────────────────────

    public function test_admin_can_view_users()
    {
        $admin = $this->admin();
        User::factory()->create(['name' => 'Visible User', 'is_admin' => false]);

        $this->actingAs($admin)
             ->get(route('admin.users'))
             ->assertStatus(200)
             ->assertSee('Visible User');
    }

    public function test_admin_users_list_excludes_other_admins()
    {
        $admin     = $this->admin();
        $otherAdmin = User::factory()->create(['name' => 'Other Admin', 'is_admin' => true]);

        $this->actingAs($admin)
             ->get(route('admin.users'))
             ->assertDontSee('Other Admin');
    }

    public function test_admin_can_search_users_by_phone()
    {
        $admin = $this->admin();
        User::factory()->create(['name' => 'Kofi Boateng', 'phone' => '0241111111']);
        User::factory()->create(['name' => 'Ama Serwaa',   'phone' => '0552222222']);

        $this->actingAs($admin)
             ->get(route('admin.users', ['search' => '0241111111']))
             ->assertSee('Kofi Boateng')
             ->assertDontSee('Ama Serwaa');
    }
}
