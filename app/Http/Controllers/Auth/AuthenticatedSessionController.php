<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman login
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Coba login
        if (! Auth::attempt($request->only('email', 'password'))) {
            return back()
                ->withInput()
                ->with('error', 'Email atau password salah!');
        }

        // Regenerasi session
        $request->session()->regenerate();

        $user = auth()->user();

        // Arahkan sesuai role
        if ($user->role === 'admin') {
            return redirect('/admin');
        }

        if ($user->role === 'jemaat') {
            return redirect('/jemaat');
        }

        // Jika role tidak dikenal
        Auth::logout();

        return redirect('/login')->with('error', 'Role akun tidak dikenali.');
    }

    /**
     * Logout
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
