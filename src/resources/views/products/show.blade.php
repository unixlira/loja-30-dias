@extends('layouts.loja')

@section('titulo', $product->name)

@section('content')
    <section>
        <div class="container produto-detalhe">
            <a href="{{ route('produtos.index') }}" class="voltar">← Todos os produtos</a>

            <p class="categoria">Categoria: {{ $product->category->name }}</p>
            <h1>{{ $product->name }}</h1>
            <strong class="preco">R$ {{ number_format($product->price, 2, ',', '.') }}</strong>

            @if ($product->price >= 150)
                <span class="selo">Frete grátis</span>
            @endif

            <p>{{ $product->description }}</p>

            <a href="#" class="botao botao-laranja">Comprar</a>
        </div>
    </section>
@endsection
