<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos</title>
</head>
<body style="font-family: sans-serif; max-width: 640px; margin: 40px auto;">
<h1>Produtos</h1>

<ul>
    @foreach ($products as $slug => $product)
        <li>
            <a href="{{ route('produtos.show', $slug) }}">{{ $product['nome'] }}</a>
            · R$ {{ number_format($product['preco'], 2, ',', '.') }}
        </li>
    @endforeach
</ul>

<p><a href="{{ route('home') }}">← Voltar para o início</a></p>
</body>
</html>
