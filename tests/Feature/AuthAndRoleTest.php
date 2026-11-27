<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_protected_routes(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('user.index'))->assertRedirect(route('login'));
    }

    public function test_register_creates_user_with_pelanggan_role_automatically(): void
    {
        $response = $this->post(route('register.submit'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'role' => 'Admin',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'role' => 'Pelanggan',
        ]);
    }

    public function test_seeder_creates_first_admin_account(): void
    {
        $this->seed();

        $this->assertDatabaseHas('users', [
            'email' => 'admin@berkahkue.com',
            'role' => 'Admin',
        ]);
    }

    public function test_admin_login_redirects_to_dashboard_and_displays_role_in_header_and_sidebar(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Utama',
            'email' => 'admin@berkahkue.com',
            'password' => 'password123',
            'role' => 'Admin',
        ]);

        $loginResponse = $this->post(route('auth.login'), [
            'email' => $admin->email,
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($admin);

        $dashboardResponse = $this->get(route('dashboard'));
        $dashboardResponse->assertOk();
        $dashboardResponse->assertSee('Admin Utama');
        $dashboardResponse->assertSee('Admin');
    }

    public function test_pelanggan_login_redirects_to_beranda_and_is_blocked_from_admin_routes(): void
    {
        $pelanggan = User::factory()->create([
            'name' => 'Siti Pelanggan',
            'email' => 'siti@berkahkue.com',
            'password' => 'password123',
            'role' => 'Pelanggan',
        ]);

        $loginResponse = $this->post(route('auth.login'), [
            'email' => $pelanggan->email,
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect(route('beranda'));
        $this->assertAuthenticatedAs($pelanggan);

        $berandaResponse = $this->get(route('beranda'));
        $berandaResponse->assertOk();
        $berandaResponse->assertSee('Siti Pelanggan');
        $berandaResponse->assertSee('Pelanggan');
        $berandaResponse->assertDontSee('Masuk / Login');

        $this->get(route('dashboard'))->assertStatus(403);
        $this->get(route('user.index'))->assertStatus(403);
    }

    public function test_forgot_password_resets_password_and_allows_login_with_new_password(): void
    {
        $user = User::factory()->create([
            'email' => 'reset@berkahkue.com',
            'password' => 'oldpassword',
            'role' => 'Pelanggan',
        ]);

        $response = $this->post(route('password.reset.submit'), [
            'email' => $user->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect(route('login'));
        $user->refresh();
        $this->assertTrue(Hash::check('newpassword123', $user->password));

        $this->post(route('auth.login'), [
            'email' => $user->email,
            'password' => 'newpassword123',
        ])->assertRedirect(route('beranda'));
    }

    public function test_logout_clears_authentication_and_protects_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'Admin',
        ]);

        $this->actingAs($admin)
            ->post(route('auth.logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_auth_pages_and_admin_user_crud_work_properly(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
        $this->get(route('password.request'))->assertOk();

        $admin = User::factory()->create([
            'role' => 'Admin',
        ]);

        $this->actingAs($admin);
        $this->get(route('user.index'))->assertOk();
        $this->get(route('user.create'))->assertOk();

        $this->post(route('user.store'), [
            'name' => 'Staff Kasir',
            'email' => 'kasir@berkahkue.com',
            'role' => 'Admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('user.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'kasir@berkahkue.com',
            'role' => 'Admin',
        ]);
    }
}
