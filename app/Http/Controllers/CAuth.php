<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class Cauth extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'username.unique' => 'Username sudah digunakan, silakan pilih yang lain.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $user = User::create([
            'name' => $request->username,
            'username' => $request->username,
            'email' => $request->email,
            'password' => $request->password,
            'level' => 'customer',
        ]);

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return redirect()->intended('/')->with('success', 'Pendaftaran berhasil! Selamat datang di SipenCamp.');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginField = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $user = User::where($loginField, $request->login)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            if ($user->level === 'admin') {
                Auth::guard('admin')->login($user);
                return redirect('/dashboard')->with('success', 'Selamat datang di Panel Admin SipenCamp.');
            }

            Auth::guard('web')->login($user);
            return redirect('/')->with('success', 'Berhasil masuk! Selamat berbelanja.');
        }
        return back()->withErrors([
            'login' => 'Email/Username atau password yang Anda masukkan salah.',
        ])->onlyInput('login');
    }

    public function logout(Request $request)
    {
        if (str_contains(url()->previous(), '/dashboard') || str_contains(url()->previous(), '/user') || str_contains(url()->previous(), '/peralatan') || str_contains(url()->previous(), '/paket') || str_contains(url()->previous(), '/kategori') || str_contains(url()->previous(), '/penyewaan') || str_contains(url()->previous(), '/pembayaran') || str_contains(url()->previous(), '/ulasan') || str_contains(url()->previous(), '/laporan')) {
            Auth::guard('admin')->logout();
        } else {
            Auth::guard('web')->logout();
        }

        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah berhasil keluar.');
    }
}