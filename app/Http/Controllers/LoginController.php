<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // Menampilkan halaman login
    public function index()
    {
        if (session()->has('admin_id')) {
            return redirect('/admin/dashboard');
        }

        return view('login');
    }

    // Proses login administrator
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $admin = DB::table('admins')
            ->where('username', $request->username)
            ->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()
                ->withErrors([
                    'login' => 'Username atau password salah!'
                ])
                ->withInput($request->only('username'));
        }

        $request->session()->regenerate();

        $request->session()->put('admin_id', $admin->id);
        $request->session()->put('admin_username', $admin->username);

        return redirect('/admin/dashboard');
    }

    // Proses logout administrator
    public function logout(Request $request)
    {
        $request->session()->forget([
            'admin_id',
            'admin_username'
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
