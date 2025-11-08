<?php

namespace App\Http\Controllers\Login;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('login.login');
    }

    public function login(Request $request)
    {
        try {
            $credentials = $request->only('username', 'password');

            if (Auth::attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->route('home');
            }

            return back()->withErrors([
                'username' => 'Username atau password salah.',
            ]);
        } catch (\Exception $e) {
            \Log::error('Login error: ' . $e->getMessage());

            return back()->withErrors([
                'username' => 'Terjadi kesalahan saat mencoba login. Silakan coba lagi nanti.',
            ]);
        }
    }

    public function home()
    {
        return view('home.home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login.form');
    }
}
