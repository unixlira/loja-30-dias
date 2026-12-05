<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product['nome'] }}</title>
</head>
<body style="font-family: sans-serif; max-width: 640px; margin: 40px auto;">
<h1>{{ $product['nome'] }}</h1>
<p><strong>R$ {{ number_format($product['preco'], 2, ',', '.') }}</strong></p>
<p>{{ $product['descricao'] }}</p>

<p><a href="{{ route('produtos.index') }}">← Todos os produtos</a></p>
</body>
</html>
