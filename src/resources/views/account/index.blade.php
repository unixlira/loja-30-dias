@extends('layouts.loja')

@section('titulo', 'Minha conta')

@section('content')

    <section class="conta">
        <div class="conta-caixa">
            {{-- Mensagem que veio do redirect com ->with('sucesso') --}}
            @if (session('sucesso'))
                <p class="aviso-sucesso">{{ session('sucesso') }}</p>
            @endif

            <h1>Olá, {{ $user->name }}!</h1>
            <p class="conta-intro">Esta é a sua área de cliente.</p>

            <dl class="conta-dados">
                <dt>E-mail</dt>
                <dd>{{ $user->email }}</dd>
                <dt>Cliente desde</dt>
                <dd>{{ $user->created_at->format('d/m/Y') }}</dd>
            </dl>

            {{-- Sair é POST com @csrf: um link GET poderia ser disparado por outro site --}}
            <form action="{{ route('sair') }}" method="POST">
                @csrf
                <button type="submit" class="botao botao-sair">Sair da conta</button>
            </form>
        </div>
    </section>

@endsection
