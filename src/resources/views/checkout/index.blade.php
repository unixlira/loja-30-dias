@extends('layouts.loja')

@section('titulo', 'Finalizar compra')

@section('content')

    <section>
        <div class="container">
            <h1 class="carrinho-titulo">Finalizar compra</h1>

            {{-- Erro de estoque que vem da transação --}}
            @error('cart')
                <p class="aviso-erro">{{ $message }}</p>
            @enderror

            <div class="checkout">
                <form action="{{ route('checkout') }}" method="POST" class="checkout-form" novalidate>
                    @csrf

                    <h2>Entrega</h2>

                    <div class="campos">
                        <label class="campo campo-largo">
                            Nome de quem recebe
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" @class(['com-erro' => $errors->has('name')])>
                            @error('name') <span class="erro">{{ $message }}</span> @enderror
                        </label>

                        <label class="campo">
                            Telefone
                            <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="(11) 90000-0000" @class(['com-erro' => $errors->has('phone')])>
                            @error('phone') <span class="erro">{{ $message }}</span> @enderror
                        </label>

                        {{-- O data-cep liga o JavaScript que busca o endereço no ViaCEP --}}
                        <label class="campo">
                            CEP
                            <input type="text" name="zipcode" value="{{ old('zipcode') }}" placeholder="00000-000" maxlength="9" data-cep @class(['com-erro' => $errors->has('zipcode')])>
                            @error('zipcode') <span class="erro">{{ $message }}</span> @enderror
                        </label>

                        <label class="campo campo-largo">
                            Rua
                            <input type="text" name="street" value="{{ old('street') }}" @class(['com-erro' => $errors->has('street')])>
                            @error('street') <span class="erro">{{ $message }}</span> @enderror
                        </label>

                        <label class="campo">
                            Número
                            <input type="text" name="number" value="{{ old('number') }}" @class(['com-erro' => $errors->has('number')])>
                            @error('number') <span class="erro">{{ $message }}</span> @enderror
                        </label>

                        <label class="campo">
                            Complemento
                            <input type="text" name="complement" value="{{ old('complement') }}">
                        </label>

                        <label class="campo">
                            Bairro
                            <input type="text" name="district" value="{{ old('district') }}" @class(['com-erro' => $errors->has('district')])>
                            @error('district') <span class="erro">{{ $message }}</span> @enderror
                        </label>

                        <label class="campo">
                            Cidade
                            <input type="text" name="city" value="{{ old('city') }}" @class(['com-erro' => $errors->has('city')])>
                            @error('city') <span class="erro">{{ $message }}</span> @enderror
                        </label>

                        <label class="campo">
                            UF
                            <input type="text" name="state" value="{{ old('state') }}" maxlength="2" @class(['com-erro' => $errors->has('state')])>
                            @error('state') <span class="erro">{{ $message }}</span> @enderror
                        </label>
                    </div>

                    <button type="submit" class="botao botao-laranja">Fazer pedido</button>
                </form>

                <aside class="carrinho-resumo">
                    <h2>Resumo</h2>

                    <ul class="resumo-itens">
                        @foreach ($items as $item)
                            <li>
                                <span>{{ $item->quantity }}× {{ $item->name }}</span>
                                <span>R$ {{ number_format($item->subtotal, 2, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <p>Subtotal <span>R$ {{ number_format($subtotal, 2, ',', '.') }}</span></p>
                    <p>Frete <span>{{ $shipping > 0 ? 'R$ ' . number_format($shipping, 2, ',', '.') : 'Grátis' }}</span></p>
                    <p class="resumo-total">Total <strong>R$ {{ number_format($subtotal + $shipping, 2, ',', '.') }}</strong></p>
                </aside>
            </div>
        </div>
    </section>

@endsection
