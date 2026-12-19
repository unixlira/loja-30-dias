@extends('layouts.loja')

@section('titulo', 'Entrar')

@section('content')

    <section class="conta">
        <div class="conta-caixa">
            <h1>Entrar</h1>
            <p class="conta-intro">Acesse sua conta da FerraKora.</p>

            <form action="{{ route('login') }}" method="POST" novalidate>
                @csrf

                <label class="campo">
                    E-mail
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" @class(['com-erro' => $errors->has('email')])>
                    @error('email') <span class="erro">{{ $message }}</span> @enderror
                </label>

                <label class="campo">
                    Senha
                    <input type="password" name="password" autocomplete="current-password" @class(['com-erro' => $errors->has('password')])>
                    @error('password') <span class="erro">{{ $message }}</span> @enderror
                </label>

                <label class="lembrar">
                    <input type="checkbox" name="remember" value="1"> Lembrar de mim
                </label>

                <button type="submit" class="botao botao-laranja">Entrar</button>
            </form>

            <p class="conta-troca">Ainda não tem conta? <a href="{{ route('cadastro') }}">Criar conta</a></p>
        </div>
    </section>

@endsection
