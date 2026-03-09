<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class AuthController extends BaseController
{
    public function login()
    {
        $data = [
            'subtitle' => 'Login',
        ];

        return view('auth.login', $data);
    }

    public function loginSubmit(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'O email e obrigatorio.',
            'email.email' => 'O email informado e invalido.',
            'password.required' => 'A senha e obrigatoria.',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();

            return redirect('/meeting');
        }

        return redirect()->route('login')
            ->withInput($request->only('email'))
            ->with('server_error', 'Email ou senha invalidos.')
            ->withErrors([
                'email' => 'Email ou senha invalidos.',
            ]);
    }

    public function logoutSubmit(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
