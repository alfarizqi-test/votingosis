<?php

namespace App\Http\Controllers\Voter;

use App\Models\Voter;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginVoterRequest;

class AuthVoterController extends Controller
{
    public function showLogin() {
        return view('auth.voter-login');
    }

    public function login(LoginVoterRequest $request) {
        $credentials = $request->only('nis');
        $voter = Voter::where('nis', $credentials['nis'])->first();
        $nis= $credentials['nis'];

        if($voter) {
            $request->session()->regenerate();

            return redirect()->route('voter.dashboard', $nis)->with('success', 'Berhasil Login sebagai Voter');
        }

        return redirect()->back()->withErrors([
            'nis' => 'Nis tidak terdaftar'
        ],403);

    }

    public function logout(Request $request) {
        Auth::logout();

        $request->session()->invalidate();

        return redirect('/')->with('success', 'Logout Berhasil');
    }
}
