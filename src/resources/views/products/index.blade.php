@extends('layouts.loja')

@section('titulo', 'Produtos')

@section('content')
    <section>
        <div class="container">
            <h1>Produtos</h1>
            <p class="intro">{{ $products->count() }} produtos esperando por você.</p>

            <div class="vitrine">
                @forelse ($products as $product)
                    <a href="{{ route('produtos.show', $product) }}" class="produto">
                        @if ($product->price >= 150)
                            <span class="selo">Frete grátis</span>
                        @endif

                        <p class="categoria">{{ $product->category->name }}</p>
                        <h2>{{ $product->name }}</h2>
                        <p>{{ $product->description }}</p>
                        <strong class="preco">R$ {{ number_format($product->price, 2, ',', '.') }}</strong>
                    </a>
                @empty
                    <p>Nenhum produto cadastrado ainda.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
