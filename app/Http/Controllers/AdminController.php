<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate(['password' => 'required']);

        // Ambil data admin dari tabel users di database
        $admin = User::where('email', 'admin@gmail.com')->first();

        // Cocokkan password input dengan hash di database
        if ($admin && Hash::check($request->password, $admin->password)) {
            $request->session()->regenerate();
            $request->session()->put('is_admin', true);

            return redirect()->route('donations.index');
        }

        return back()->withErrors(['password' => 'Password salah.']);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('is_admin');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('donations.index');
    }
}