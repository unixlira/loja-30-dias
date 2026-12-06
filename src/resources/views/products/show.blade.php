@extends('layouts.loja')

@section('titulo', $product['nome'])

@section('content')
    <section>
        <div class="container produto-detalhe">
            <a href="{{ route('produtos.index') }}" class="voltar">← Todos os produtos</a>

            <h1>{{ $product['nome'] }}</h1>
            <strong class="preco">R$ {{ number_format($product['preco'], 2, ',', '.') }}</strong>

            @if ($product['preco'] >= 150)
                <span class="selo">Frete grátis</span>
            @endif

            <p>{{ $product['descricao'] }}</p>

            <a href="#" class="botao botao-laranja">Comprar</a>
        </div>
    </section>
@endsection
