<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\WelcomeUser;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Throwable;

class AuthController extends Controller
{
    private function redirectByRole(User $user)
    {
        if ($user->role === 'Admin') {
            return redirect()->intended(route('dashboard'));
        }

        return redirect()->intended(route('beranda'));
    }

    public function index()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('guest.login');
    }

    public function login(Request $request, CartService $cartService)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            session(['last_login' => now()->format('d M Y, H:i')]);

            $pendingResult = null;
            if (session()->has('pending_cart_action')) {
                $pendingResult = $cartService->applyPendingAction(session()->pull('pending_cart_action'));
            }

            $response = $this->redirectByRole(Auth::user())
                ->with('success', 'Login berhasil! Selamat datang, ' . Auth::user()->name . '.');

            if ($pendingResult && ! $pendingResult['ok'] && ! empty($pendingResult['message'])) {
                $response->with('error', $pendingResult['message']);
            }

            return $response;
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->with('error', 'Email atau password salah! Silakan coba lagi.')
            ->onlyInput('email');
    }

    public function registerForm()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('guest.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar, gunakan email lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'Pelanggan',
        ]);

        $user->notify(new WelcomeUser());

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! Akun Anda terdaftar dengan role Pelanggan dan email selamat datang telah dikirim. Silakan login.');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request, CartService $cartService)
    {
        try {
            try {
                $googleUser = Socialite::driver('google')->user();
            } catch (InvalidStateException $e) {
                $googleUser = Socialite::driver('google')->stateless()->user();
            }

            $emailUser = $googleUser->getEmail();
            $user = User::where('email', $emailUser)->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName() ?: explode('@', $emailUser)[0],
                    'email' => $emailUser,
                    'password' => Hash::make(Str::random(24)),
                    'role' => 'Pelanggan',
                ]);
            }

            Auth::login($user);
            $request->session()->regenerate();
            session(['last_login' => now()->format('d M Y, H:i')]);

            $pendingResult = null;
            if (session()->has('pending_cart_action')) {
                $pendingResult = $cartService->applyPendingAction(session()->pull('pending_cart_action'));
            }

            $response = $this->redirectByRole($user)
                ->with('success', 'Login dengan Google berhasil! Selamat datang, ' . $user->name . '.');

            if ($pendingResult && ! $pendingResult['ok'] && ! empty($pendingResult['message'])) {
                $response->with('error', $pendingResult['message']);
            }

            return $response;
        } catch (Throwable $e) {
            Log::warning('Google Socialite login gagal: ' . $e->getMessage());

            return redirect()->route('login')
                ->with('error', 'Login dengan Google gagal atau dibatalkan. Silakan coba lagi.');
        }
    }

    public function forgotPasswordForm()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('guest.forgot-password');
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.exists' => 'Email tidak ditemukan pada sistem.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = User::where('email', $validated['email'])->firstOrFail();
        $user->update([
            'password' => $validated['password'],
        ]);

        return redirect()->route('login')
            ->with('success', 'Password berhasil direset! Silakan login dengan password baru.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }
}
