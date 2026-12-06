@extends('layouts.loja')

@section('titulo', 'Início')

@section('content')
    <section class="abertura">
        <div class="container">
            <span class="etiqueta">{{ $titulo }}</span>
            <h1>Tudo o que você precisa para sua casa.</h1>
            <p>Utilidades e ferramentas escolhidas a dedo, com entrega rápida para todo o Brasil.</p>
            <p class="acoes">
                <a href="{{ route('produtos.index') }}" class="botao botao-laranja">Ver produtos</a>
                <a href="{{ route('sobre') }}" class="botao">Sobre a loja</a>
            </p>
        </div>
    </section>
@endsection
