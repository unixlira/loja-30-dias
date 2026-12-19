@extends('layouts.loja')

@section('titulo', 'Carrinho')

@section('content')

    <section>
        <div class="container">
            <h1 class="carrinho-titulo">Seu carrinho</h1>

            @if (session('sucesso'))
                <p class="aviso-sucesso">{{ session('sucesso') }}</p>
            @endif

            @if ($items->isEmpty())
                <div class="carrinho-vazio">
                    <p>Seu carrinho está vazio.</p>
                    <a href="{{ route('produtos.index') }}" class="botao botao-laranja">Ver produtos</a>
                </div>
            @else
                <div class="carrinho">
                    <ul class="carrinho-itens">
                        @foreach ($items as $item)
                            <li class="carrinho-item">
                                <img src="{{ $item->photoUrl() }}" alt="{{ $item->name }}">

                                <div class="carrinho-info">
                                    <a href="{{ route('produtos.show', $item) }}">{{ $item->name }}</a>
                                    <span>R$ {{ number_format($item->price, 2, ',', '.') }} cada</span>
                                </div>

                                {{-- Um formulário para cada botão: o − manda a quantidade menos 1, o + mais 1 --}}
                                <div class="quantidade">
                                    <form action="{{ route('carrinho.update', $item) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="quantity" value="{{ $item->quantity - 1 }}">
                                        <button type="submit" aria-label="Diminuir">−</button>
                                    </form>

                                    <span>{{ $item->quantity }}</span>

                                    <form action="{{ route('carrinho.update', $item) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                        <button type="submit" aria-label="Aumentar" @disabled($item->quantity >= $item->stock)>+</button>
                                    </form>
                                </div>

                                <strong class="carrinho-subtotal">R$ {{ number_format($item->subtotal, 2, ',', '.') }}</strong>

                                <form action="{{ route('carrinho.destroy', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="carrinho-remover">Remover</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>

                    <aside class="carrinho-resumo">
                        <h2>Resumo</h2>
                        <p>Total <strong>R$ {{ number_format($total, 2, ',', '.') }}</strong></p>
                        <a href="{{ route('checkout') }}" class="botao botao-laranja">Finalizar compra</a>
                        <a href="{{ route('produtos.index') }}" class="carrinho-continuar">Continuar comprando</a>
                    </aside>
                </div>
            @endif
        </div>
    </section>

@endsection
