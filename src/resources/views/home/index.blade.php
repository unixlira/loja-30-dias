<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Loja Laravel</title>
</head>
<body style="font-family: sans-serif; max-width: 640px; margin: 40px auto;">
    <h1>Tudo o que você precisa para sua casa.</h1>
    <p>{{ $titulo }}</p>

    <ul>
        <li><a href=" {{ route('produtos.index') }}">Ver Produtos</a></li>
        <li><a href="{{ route('sobre') }}">Sobre a Loja</a></li>
    </ul>
</body>
</html>
