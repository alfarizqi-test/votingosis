<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginAdminRequest;

class AuthAdminController extends Controller
{
    public function showLogin() {
        return view('auth.admin-login');
    }

    public function login(LoginAdminRequest $request) {
        $credentials = $request->only('username', 'password');

        if(Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard')->with('success', 'Berhasil Login sebagai Admin');
        }

        return redirect()->back()->withErrors([
            'username' => 'Username atau password salah'
        ],403);

    }

    public function logout(Request $request) {
        Auth::logout();

        $request->session()->invalidate();

        return redirect('/')->with('success', 'Logout Berhasil');
    }
}
