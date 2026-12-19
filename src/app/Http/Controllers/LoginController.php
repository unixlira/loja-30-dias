<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Mostra o formulário de login
    public function create()
    {
        return view('auth.login');
    }

    // Confere e-mail e senha e abre a sessão
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'required' => 'Preencha este campo.',
            'email.email' => 'Digite um e-mail válido.',
        ]);

        // attempt: busca pelo e-mail e compara a senha com o hash do banco
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'E-mail ou senha incorretos.'])
                ->onlyInput('email');
        }

        // Sessão nova depois do login (protege contra session fixation)
        $request->session()->regenerate();

        // Volta para a página que o cliente tentou abrir, ou para a conta
        return redirect()->intended(route('minha-conta'));
    }

    // Sai da conta
    public function destroy(Request $request)
    {
        Auth::logout();

        // Apaga os dados da sessão e gera um token CSRF novo
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
