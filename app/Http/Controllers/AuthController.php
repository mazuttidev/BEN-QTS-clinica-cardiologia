<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'senha' => ['required'],
        ]);

        $usuario = \App\Models\Usuario::where('email', $credentials['email'])->first();

        if ($usuario && ! $usuario->ativo) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Sua conta está inativa. Contate o administrador.']);
        }

        if (! Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['senha']], $request->boolean('lembrar'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'E-mail ou senha incorretos.']);
        }

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
