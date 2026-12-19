@extends('layouts.loja')

@section('titulo', 'Pedido ' . $order->id)

@section('content')

    <section class="conta">
        <div class="conta-caixa pedido">
            @if (session('sucesso'))
                <p class="aviso-sucesso">{{ session('sucesso') }}</p>
            @endif

            <h1>Pedido nº {{ $order->id }}</h1>
            <p class="conta-intro">Feito em {{ $order->created_at->format('d/m/Y \à\s H:i') }} · aguardando pagamento</p>

            <ul class="resumo-itens">
                @foreach ($order->items as $item)
                    <li>
                        <span>{{ $item->quantity }}× {{ $item->product_name }}</span>
                        <span>R$ {{ number_format($item->subtotal, 2, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>

            <p class="pedido-linha">Frete <span>{{ $order->shipping > 0 ? 'R$ ' . number_format($order->shipping, 2, ',', '.') : 'Grátis' }}</span></p>
            <p class="pedido-linha resumo-total">Total <strong>R$ {{ number_format($order->total, 2, ',', '.') }}</strong></p>

            <h2 class="pedido-entrega">Entrega</h2>
            <p>
                {{ $order->name }} · {{ $order->phone }}<br>
                {{ $order->street }}, {{ $order->number }} {{ $order->complement }}<br>
                {{ $order->district }} · {{ $order->city }}/{{ $order->state }} · CEP {{ $order->zipcode }}
            </p>
        </div>
    </section>

@endsection
