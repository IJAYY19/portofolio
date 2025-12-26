<?php

// app/Http/Controllers/Auth/LoginController.php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;

class LoginController extends Controller
{
    // Menampilkan halaman login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Memproses data login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // --- CATAT LOG LOGIN ---
            ActivityLog::record('Login', 'Admin berhasil login ke dashboard');
            // -----------------------

            return redirect()->intended('/admin/dashboard');
        }

        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ])->onlyInput('username');
    }

    // Proses logout
    public function logout(Request $request)
    {
        // --- CATAT LOG LOGOUT SEBELUM SESSION DIHAPUS ---
        // Agar sistem tahu siapa yang logout
        if (Auth::check()) {
            ActivityLog::record('Logout', 'Admin keluar dari dashboard');
        }
        // ------------------------------------------------

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
