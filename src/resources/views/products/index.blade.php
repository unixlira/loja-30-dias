@extends('layouts.loja')

@section('titulo', 'Produtos')

@section('content')
    <section>
        <div class="container">
            <h1>Produtos</h1>
            <p class="intro">{{ count($products) }} produtos esperando por você.</p>

            <div class="vitrine">
                @forelse ($products as $slug => $product)
                    <a href="{{ route('produtos.show', $slug) }}" class="produto">
                        @if ($product['preco'] >= 150)
                            <span class="selo">Frete grátis</span>
                        @endif

                        <h2>{{ $product['nome'] }}</h2>
                        <p>{{ $product['descricao'] }}</p>
                        <strong class="preco">R$ {{ number_format($product['preco'], 2, ',', '.') }}</strong>
                    </a>
                @empty
                    <p>Nenhum produto cadastrado ainda.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
