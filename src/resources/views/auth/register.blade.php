@extends('layouts.loja')

@section('titulo', 'Criar conta')

@section('content')

    <section class="conta">
        <div class="conta-caixa">
            <h1>Criar conta</h1>
            <p class="conta-intro">Leva menos de um minuto.</p>

            <form action="{{ route('cadastro') }}" method="POST" novalidate>
                {{-- Sem o @csrf o Laravel recusa o formulário (erro 419) --}}
                @csrf

                <label class="campo">
                    Nome
                    <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" @class(['com-erro' => $errors->has('name')])>
                    @error('name') <span class="erro">{{ $message }}</span> @enderror
                </label>

                <label class="campo">
                    E-mail
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" @class(['com-erro' => $errors->has('email')])>
                    @error('email') <span class="erro">{{ $message }}</span> @enderror
                </label>

                <label class="campo">
                    Senha
                    <input type="password" name="password" autocomplete="new-password" @class(['com-erro' => $errors->has('password')])>
                    @error('password') <span class="erro">{{ $message }}</span> @enderror
                </label>

                <label class="campo">
                    Repita a senha
                    <input type="password" name="password_confirmation" autocomplete="new-password">
                </label>

                <button type="submit" class="botao botao-laranja">Criar minha conta</button>
            </form>

            <p class="conta-troca">Já tem conta? <a href="{{ route('login') }}">Entrar</a></p>
        </div>
    </section>

@endsection
