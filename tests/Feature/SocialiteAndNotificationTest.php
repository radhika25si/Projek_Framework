<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use App\Models\User;
use App\Notifications\WelcomePelanggan;
use App\Notifications\WelcomeUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class SocialiteAndNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_shows_login_with_google_button(): void
    {
        $response = $this->get('/auth');

        $response->assertOk();
        $response->assertSee(route('redirect.google'), false);
        $response->assertSee('Login with Google');
    }

    public function test_redirect_to_google_redirects_to_google_oauth(): void
    {
        $googleOAuthUrl = 'https://accounts.google.com/o/oauth2/auth';

        $provider = Mockery::mock();
        $provider->shouldReceive('redirect')
            ->once()
            ->andReturn(redirect($googleOAuthUrl));

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn($provider);

        $response = $this->get('/auth/redirect-google');

        $response->assertRedirect($googleOAuthUrl);
    }

    public function test_google_callback_creates_pelanggan_user_and_logs_in(): void
    {
        $googleUser = Mockery::mock();
        $googleUser->shouldReceive('getName')
            ->andReturn('Google User');
        $googleUser->shouldReceive('getEmail')
            ->once()
            ->andReturn('googleuser@gmail.com');

        $provider = Mockery::mock();
        $provider->shouldReceive('user')
            ->once()
            ->andReturn($googleUser);

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn($provider);

        $response = $this->get('/google/callback');

        $response->assertRedirect(route('beranda'));
        $response->assertSessionHas('last_login');

        $user = User::where('email', 'googleuser@gmail.com')->first();

        $this->assertNotNull($user);
        $this->assertSame('Google User', $user->name);
        $this->assertSame('Pelanggan', $user->role);
        $this->assertAuthenticatedAs($user);
        $this->assertNotEmpty(session('last_login'));
    }

    public function test_google_callback_logs_in_existing_admin_and_redirects_to_dashboard(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Berkah',
            'email' => 'admin.google@berkahkue.com',
            'role' => 'Admin',
        ]);

        $googleUser = Mockery::mock();
        $googleUser->shouldReceive('getName')
            ->andReturn('Admin Berkah Google');
        $googleUser->shouldReceive('getEmail')
            ->once()
            ->andReturn($admin->email);

        $provider = Mockery::mock();
        $provider->shouldReceive('user')
            ->once()
            ->andReturn($googleUser);

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn($provider);

        $response = $this->get('/google/callback');

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('last_login');

        $this->assertAuthenticatedAs($admin);
        $this->assertSame(1, User::where('email', $admin->email)->count());
    }

    public function test_google_callback_handles_cancelled_or_failed_oauth_gracefully(): void
    {
        $provider = Mockery::mock();
        $provider->shouldReceive('user')
            ->once()
            ->andThrow(new RuntimeException('Access denied'));

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn($provider);

        $response = $this->get('/google/callback');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_register_sends_welcome_user_notification_with_personalized_mail_content(): void
    {
        Notification::fake();

        $response = $this->post(route('register.submit'), [
            'name' => 'Ayu Lestari',
            'email' => 'ayu@berkahkue.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('login'));

        $user = User::where('email', 'ayu@berkahkue.com')->first();
        $this->assertNotNull($user);

        Notification::assertSentTo(
            $user,
            WelcomeUser::class,
            function (WelcomeUser $notification, array $channels) use ($user): bool {
                $mail = $notification->toMail($user);
                $lines = implode("\n", array_merge($mail->introLines, $mail->outroLines));

                $this->assertContains('mail', $channels);
                $this->assertInstanceOf(MailMessage::class, $mail);
                $this->assertStringContainsString($user->name, (string) $mail->subject);
                $this->assertStringContainsString($user->name, (string) $mail->greeting);
                $this->assertStringContainsString($user->name, $lines);
                $this->assertStringContainsString($user->email, $lines);

                return true;
            }
        );
    }

    public function test_admin_creating_user_sends_welcome_user_notification(): void
    {
        Notification::fake();

        $admin = User::factory()->create([
            'role' => 'Admin',
        ]);

        $response = $this->actingAs($admin)->post(route('user.store'), [
            'name' => 'Rina Kasir',
            'email' => 'rina.kasir@berkahkue.com',
            'role' => 'Pelanggan',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('user.index'));

        $createdUser = User::where('email', 'rina.kasir@berkahkue.com')->first();
        $this->assertNotNull($createdUser);

        Notification::assertSentTo(
            $createdUser,
            WelcomeUser::class,
            function (WelcomeUser $notification, array $channels) use ($createdUser): bool {
                $mail = $notification->toMail($createdUser);
                $lines = implode("\n", array_merge($mail->introLines, $mail->outroLines));

                $this->assertContains('mail', $channels);
                $this->assertInstanceOf(MailMessage::class, $mail);
                $this->assertStringContainsString($createdUser->name, (string) $mail->subject);
                $this->assertStringContainsString($createdUser->name, (string) $mail->greeting);
                $this->assertStringContainsString($createdUser->name, $lines);
                $this->assertStringContainsString($createdUser->email, $lines);

                return true;
            }
        );
    }

    public function test_admin_creating_pelanggan_sends_welcome_pelanggan_notification(): void
    {
        Notification::fake();

        $admin = User::factory()->create([
            'role' => 'Admin',
        ]);

        $response = $this->actingAs($admin)->post(route('pelanggan.store'), [
            'nama' => 'Dewi Anggraini',
            'jenis_kelamin' => 'Perempuan',
            'email' => 'dewi@berkahkue.com',
            'nomor_telepon' => '081234567890',
            'alamat' => 'Jl. Sudirman No. 10, Pekanbaru',
        ]);

        $response->assertRedirect(route('pelanggan.index'));

        $pelanggan = Pelanggan::where('email', 'dewi@berkahkue.com')->first();
        $this->assertNotNull($pelanggan);

        Notification::assertSentTo(
            $pelanggan,
            WelcomePelanggan::class,
            function (WelcomePelanggan $notification, array $channels) use ($pelanggan): bool {
                $mail = $notification->toMail($pelanggan);
                $lines = implode("\n", array_merge($mail->introLines, $mail->outroLines));

                $this->assertContains('mail', $channels);
                $this->assertInstanceOf(MailMessage::class, $mail);
                $this->assertStringContainsString($pelanggan->nama, (string) $mail->subject);
                $this->assertStringContainsString($pelanggan->nama, (string) $mail->greeting);
                $this->assertStringContainsString($pelanggan->nama, $lines);
                $this->assertStringContainsString($pelanggan->email, $lines);
                $this->assertStringContainsString($pelanggan->nomor_telepon, $lines);

                return true;
            }
        );
    }

    public function test_notifications_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasTable('notifications'));
        $this->assertTrue(Schema::hasColumns('notifications', [
            'id',
            'type',
            'notifiable_type',
            'notifiable_id',
            'data',
            'read_at',
            'created_at',
            'updated_at',
        ]));
    }
}
