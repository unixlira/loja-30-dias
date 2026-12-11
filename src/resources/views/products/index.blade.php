@extends('layouts.loja')

@section('titulo', 'Produtos')

@section('content')
    <section>
        <div class="container">
            <h1>Produtos</h1>
            <p class="intro">{{ $products->total() }} produtos esperando por você.</p>

            <div class="vitrine">
                @forelse ($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @empty
                    <p>Nenhum produto por aqui.</p>
                @endforelse
            </div>

            {{ $products->links('partials.pagination') }}
        </div>
    </section>
@endsection
