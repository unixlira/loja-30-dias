<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // Mostra o formulário de cadastro
    public function create()
    {
        return view('auth.register');
    }

    // Recebe o formulário, valida, cria o cliente e já deixa logado
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'required' => 'Preencha este campo.',
            'email.email' => 'Digite um e-mail válido.',
            'email.unique' => 'Este e-mail já tem cadastro. Faça login.',
            'password.min' => 'A senha precisa ter pelo menos 8 caracteres.',
            'password.confirmed' => 'As duas senhas não são iguais.',
        ]);

        // A senha NUNCA vai pura para o banco: o Hash::make gera o bcrypt
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Loga o cliente novo e troca o id da sessão
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('minha-conta')
            ->with('sucesso', 'Conta criada! Bem-vindo à FerraKora.');
    }
}
