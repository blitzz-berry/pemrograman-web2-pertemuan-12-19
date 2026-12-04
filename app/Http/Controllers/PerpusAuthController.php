<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

// Pertemuan 14: registrasi, login, logout, dan dashboard portal e-perpustakaan.
class PerpusAuthController extends Controller
{
    public function register()
    {
        return view('perpus_register');
    }

    public function simpanRegister(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['pustakawan', 'anggota'])],
        ]);
        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/perpus/dashboard');
    }

    public function login()
    {
        return view('perpus_login');
    }

    public function cekLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials)) {
            return back()->withErrors(['email' => 'Email atau password tidak sesuai.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended('/perpus/dashboard');
    }

    public function dashboard()
    {
        return view('perpus_dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/perpus/login');
    }
}
