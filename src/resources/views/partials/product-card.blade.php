{{-- O card de um produto. Quem chama manda a variável $product --}}
<a href="{{ route('produtos.show', $product) }}" class="produto">
    @if ($product->price >= 150)
        <span class="selo">Frete grátis</span>
    @endif

    <p class="categoria">{{ $product->category->name }}</p>
    <h2>{{ $product->name }}</h2>
    <p class="descricao">{{ $product->description }}</p>
    <strong class="preco">R$ {{ number_format($product->price, 2, ',', '.') }}</strong>
</a>
