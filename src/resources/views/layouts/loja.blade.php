<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inicio') · {{ config('app.name') }}</title>
    {{-- O CSS da loja inteira, servido direto da pasta public --}}
    <link rel="stylesheet" href="{{ asset('css/loja.css') }}">
    {{-- O JavaScript da loja; o defer espera a página carregar antes de rodar --}}
    <script src="{{ asset('js/loja.js') }}" defer></script>
</head>
<body>

    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

</body>
</html>
