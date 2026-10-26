<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        if ($username === $password) {
            return redirect()->route('dashboard');
        }

        return redirect()->route('login')
            ->with('error', 'Username atau password salah! Silakan coba lagi.')
            ->withInput();
    }
}
