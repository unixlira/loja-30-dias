<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    // Formulário "esqueci minha senha": só o e-mail
    public function create()
    {
        return view('auth.forgot-password');
    }

    // Gera o token e manda o link por e-mail
    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'required' => 'Preencha este campo.',
            'email.email' => 'Digite um e-mail válido.',
        ]);

        // O Password broker grava o token (com hash) em password_reset_tokens e envia o e-mail
        Password::sendResetLink($request->only('email'));

        // Mesma resposta para e-mail que existe ou não: ninguém descobre quem é cliente
        return back()->with('sucesso', 'Se este e-mail tiver cadastro, você vai receber o link para criar uma nova senha.');
    }
}
