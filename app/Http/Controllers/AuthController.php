<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('Login');
    }

    // Menerima input dan memproses login
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // Daftar user contoh (bisa diganti sesuai kebutuhan)
        $users = [
            ['username' => 'admin', 'password' => '1234'],
            ['username' => 'user', 'password' => 'abcd']
        ];

        // Cek apakah username & password cocok
        foreach ($users as $user) {
            if ($request->username === $user['username'] && $request->password === $user['password']) {
                // Redirect ke dashboard dengan membawa username
                return redirect()->route('dashboard')->with('username', $user['username']);
            }
        }

        // Jika tidak cocok
        return redirect()->route('login')->with('error', 'Username atau password salah!');
    }

    // Menampilkan halaman dashboard
    public function showDashboard()
    {
        $username = session('username', 'Guest');
        return view('Dashboard', compact('username'));
    }
}
