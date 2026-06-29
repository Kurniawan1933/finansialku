<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('login.index');
    }

    public function proses(Request $request)
    {
        // Validasi input
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Cek email dan password
        if (Auth::attempt([
            'email'    => $request->email,
            'password' => $request->password,
        ])) {

            // Buat session baru
            $request->session()->regenerate();

            // Redirect ke Dashboard
            return redirect('/dashboard');
        }

        // Jika gagal login
        return back()
            ->with('error', 'Email atau Password salah!')
            ->withInput();
    }

                public function logout(Request $request)
            {
                Auth::logout();

                $request->session()->invalidate();

                $request->session()->regenerateToken();

                return redirect('/login');
            }
}
