@extends('layouts.loja')

@section('titulo', $search ? "Busca: $search" : 'Produtos')

@section('content')
    <section>
        <div class="container">
            @if ($search)
                {{-- Com busca: o título mostra o que a pessoa digitou. As chaves duplas escapam o texto --}}
                <h1>Resultados para "{{ $search }}"</h1>
                <p class="intro">{{ $products->total() }} {{ $products->total() === 1 ? 'produto encontrado' : 'produtos encontrados' }}.</p>
            @else
                <h1>Produtos</h1>
                <p class="intro">{{ $products->total() }} produtos esperando por você.</p>
            @endif

            <div class="vitrine">
                @forelse ($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @empty
                    <div class="busca-vazia">
                        <p>Nenhum produto encontrado. Tente outra palavra, como <b>panela</b> ou <b>lanterna</b>.</p>
                        <a href="{{ route('produtos.index') }}" class="botao botao-laranja">Ver todos os produtos</a>
                    </div>
                @endforelse
            </div>

            {{ $products->links('partials.pagination') }}
        </div>
    </section>
@endsection
