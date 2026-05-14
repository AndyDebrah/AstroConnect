<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    // ── Signup ────────────────────────────────────────────────────

    public function test_signup_page_loads()
    {
        $this->get(route('signup'))->assertStatus(200)->assertSee('Create Account');
    }

    public function test_user_can_signup_with_valid_data()
    {
        $response = $this->post(route('signup'), [
            'name'                  => 'Kwame Mensah',
            'phone'                 => '0241234567',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('user.dashboard'));
        $this->assertDatabaseHas('users', ['phone' => '0241234567', 'name' => 'Kwame Mensah']);
    }

    public function test_user_is_auto_logged_in_after_signup()
    {
        $this->post(route('signup'), [
            'name'                  => 'Auto Login',
            'phone'                 => '0541234567',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $this->assertAuthenticated();
    }

    public function test_signup_fails_with_duplicate_phone()
    {
        User::factory()->create(['phone' => '0241234567']);

        $this->post(route('signup'), [
            'name'                  => 'Another User',
            'phone'                 => '0241234567',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertSessionHasErrors('phone');
    }

    public function test_signup_fails_with_invalid_phone_format()
    {
        $this->post(route('signup'), [
            'name'                  => 'Bad Phone',
            'phone'                 => '12345',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertSessionHasErrors('phone');
    }

    public function test_signup_fails_with_short_password()
    {
        $this->post(route('signup'), [
            'name'                  => 'Short Pass',
            'phone'                 => '0241234567',
            'password'              => '123',
            'password_confirmation' => '123',
        ])->assertSessionHasErrors('password');
    }

    public function test_signup_fails_when_passwords_do_not_match()
    {
        $this->post(route('signup'), [
            'name'                  => 'Mismatch',
            'phone'                 => '0241234567',
            'password'              => 'secret123',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrors('password');
    }

    // ── Login ─────────────────────────────────────────────────────

    public function test_login_page_loads()
    {
        $this->get(route('login'))->assertStatus(200)->assertSee('Sign In');
    }

    public function test_user_can_login_with_correct_credentials()
    {
        User::factory()->create([
            'phone'    => '0241234567',
            'password' => Hash::make('secret123'),
        ]);

        $this->post(route('login'), ['phone' => '0241234567', 'password' => 'secret123'])
             ->assertRedirect(route('user.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_admin_is_redirected_to_admin_dashboard_on_login()
    {
        User::factory()->create([
            'phone'    => '0200000000',
            'password' => Hash::make('admin123'),
            'is_admin' => true,
        ]);

        $this->post(route('login'), ['phone' => '0200000000', 'password' => 'admin123'])
             ->assertRedirect(route('admin.dashboard'));
    }

    public function test_login_fails_with_wrong_password()
    {
        User::factory()->create([
            'phone'    => '0241234567',
            'password' => Hash::make('correct'),
        ]);

        $this->post(route('login'), ['phone' => '0241234567', 'password' => 'wrong'])
             ->assertSessionHasErrors('phone');

        $this->assertGuest();
    }

    public function test_login_fails_with_unknown_phone()
    {
        $this->post(route('login'), ['phone' => '0200000000', 'password' => 'anything'])
             ->assertSessionHasErrors('phone');
    }

    // ── Logout ────────────────────────────────────────────────────

    public function test_authenticated_user_can_logout()
    {
        $user = User::factory()->create();
        $this->actingAs($user)
             ->post(route('logout'))
             ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    // ── Guest redirects ───────────────────────────────────────────

    public function test_guest_is_redirected_from_dashboard()
    {
        $this->get(route('user.dashboard'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_is_redirected_from_login_page()
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('login'))->assertRedirect(route('user.dashboard'));
    }
}
