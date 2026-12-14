@extends('layouts.loja')

@section('titulo', 'Início')

@section('content')
    {{-- O banner inteiro é um link para a vitrine --}}
    <section class="hero">
        <a href="{{ route('produtos.index') }}">
            <img
                class="hero-banner"
                src="{{ asset('img/banner-home.webp') }}"
                alt="Ferramenta boa, preço de verdade: ofertas da semana na FerraKora"
                width="2160"
                height="720"
            >
        </a>
    </section>

    {{-- Departamentos: um círculo para cada categoria do banco --}}
    <section class="departamentos">
        <div class="container">
            <h2>Departamentos</h2>

            <div class="departamentos-lista">
                @foreach ($categories as $category)
                    <a href="{{ route('produtos.index', ['departamento' => $category->slug]) }}" class="departamento">
                        <img src="{{ asset('img/departamentos/' . $category->slug . '.svg') }}" alt="" width="120" height="120">
                        <span>{{ $category->name }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Destaques da semana: o texto à esquerda e os cards deslizando à direita --}}
    <section class="destaques">
        <div class="container destaques-grade">
            <div class="destaques-texto">
                <h2>Destaques da semana</h2>
                <p>Ferramentas escolhidas para a sua bancada, com frete grátis nas compras acima de R$ 150.</p>
            </div>

            <div class="carrossel">
                <div class="carrossel-trilho">
                    @foreach ($highlights as $product)
                        <a href="{{ route('produtos.show', $product) }}" class="card-destaque">
                            <img src="{{ asset('img/departamentos/' . $product->category->slug . '.svg') }}" alt="" width="120" height="120">
                            <span class="categoria">{{ $product->category->name }}</span>
                            <strong>{{ $product->name }}</strong>
                            <span class="preco">R$ {{ number_format($product->price, 2, ',', '.') }}</span>
                        </a>
                    @endforeach
                </div>

                <button class="carrossel-seta carrossel-anterior" type="button" aria-label="Voltar">&lsaquo;</button>
                <button class="carrossel-seta carrossel-proximo" type="button" aria-label="Avançar">&rsaquo;</button>
            </div>
        </div>
    </section>
@endsection
