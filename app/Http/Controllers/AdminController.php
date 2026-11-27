<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate(['password' => 'required']);

        if ($request->password === env('ADMIN_PASSWORD')) {
            $request->session()->put('is_admin', true);
            return redirect()->route('donations.index');
        }

        return back()->withErrors(['password' => 'Password salah.']);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('is_admin');

        return redirect()->route('donations.index');
    }
}