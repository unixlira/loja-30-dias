@extends('layouts.loja')

@section('titulo', 'Nova senha')

@section('content')

    <section class="conta">
        <div class="conta-caixa">
            <h1>Criar nova senha</h1>
            <p class="conta-intro">Escolha uma senha com pelo menos 8 caracteres.</p>

            <form action="{{ route('password.update') }}" method="POST" novalidate>
                @csrf

                {{-- O token do link vai escondido no formulário --}}
                <input type="hidden" name="token" value="{{ $token }}">

                <label class="campo">
                    E-mail
                    <input type="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" @class(['com-erro' => $errors->has('email')])>
                    @error('email') <span class="erro">{{ $message }}</span> @enderror
                </label>

                <label class="campo">
                    Nova senha
                    <input type="password" name="password" autocomplete="new-password" @class(['com-erro' => $errors->has('password')])>
                    @error('password') <span class="erro">{{ $message }}</span> @enderror
                </label>

                <label class="campo">
                    Repita a nova senha
                    <input type="password" name="password_confirmation" autocomplete="new-password">
                </label>

                <button type="submit" class="botao botao-laranja">Salvar nova senha</button>
            </form>
        </div>
    </section>

@endsection
