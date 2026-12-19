@extends('layouts.loja')

@section('titulo', $product->name)

@section('content')
    <section>
        <div class="container">
            {{-- Trilha: Início › Departamento › Produto --}}
            <nav class="trilha" aria-label="Você está em">
                <a href="{{ route('home') }}">Início</a> ›
                <a href="{{ route('produtos.index', ['departamento' => $product->category->slug]) }}">{{ $product->category->name }}</a> ›
                <span>{{ $product->name }}</span>
            </nav>

            <div class="produto-pagina">
                {{-- Galeria: a foto grande e as miniaturas. Quem troca a foto é o public/js/loja.js --}}
                <div class="galeria">
                    <img src="{{ $images[0] }}" alt="{{ $product->name }}" class="galeria-foto">

                    <div class="galeria-miniaturas">
                        @foreach ($images as $image)
                            <button type="button" @class(['ativa' => $loop->first]) data-foto="{{ $image }}" aria-label="Ver foto {{ $loop->iteration }}">
                                <img src="{{ $image }}" alt="">
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="produto-detalhe">
                    <p class="categoria">{{ $product->category->name }}</p>
                    <h1>{{ $product->name }}</h1>
                    <strong class="preco">R$ {{ number_format($product->price, 2, ',', '.') }}</strong>

                    @if ($product->price >= 150)
                        <span class="selo">Frete grátis</span>
                    @endif

                    @if ($product->stock > 5)
                        <p class="estoque">Em estoque</p>
                    @elseif ($product->stock > 0)
                        <p class="estoque poucas">Últimas unidades em estoque</p>
                    @else
                        <p class="estoque esgotado">Esgotado</p>
                    @endif

                    <p>{{ $product->description }}</p>

                    @if ($product->stock > 0)
                        {{-- POST para o carrinho, com a quantidade escolhida --}}
                        <form action="{{ route('carrinho.store', $product) }}" method="POST" class="comprar">
                            @csrf
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" aria-label="Quantidade">
                            <button type="submit" class="botao botao-laranja">Adicionar ao carrinho</button>
                        </form>
                    @else
                        <span class="botao botao-desativado">Indisponível</span>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Veja também: o mesmo card e o mesmo grid da vitrine --}}
    @if ($related->isNotEmpty())
        <section class="relacionados">
            <div class="container">
                <h2>Veja também</h2>

                <div class="vitrine">
                    @foreach ($related as $relatedProduct)
                        @include('partials.product-card', ['product' => $relatedProduct])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
