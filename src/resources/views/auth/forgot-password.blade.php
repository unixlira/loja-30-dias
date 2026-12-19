@extends('layouts.loja')

@section('titulo', 'Esqueci minha senha')

@section('content')

    <section class="conta">
        <div class="conta-caixa">
            @if (session('sucesso'))
                <p class="aviso-sucesso">{{ session('sucesso') }}</p>
            @endif

            <h1>Esqueci minha senha</h1>
            <p class="conta-intro">Digite seu e-mail e mandamos um link para criar uma senha nova.</p>

            <form action="{{ route('password.email') }}" method="POST" novalidate>
                @csrf

                <label class="campo">
                    E-mail
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" @class(['com-erro' => $errors->has('email')])>
                    @error('email') <span class="erro">{{ $message }}</span> @enderror
                </label>

                <button type="submit" class="botao botao-laranja">Enviar o link</button>
            </form>

            <p class="conta-troca">Lembrou? <a href="{{ route('login') }}">Entrar</a></p>
        </div>
    </section>

@endsection
