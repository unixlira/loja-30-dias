<header class="topo">
    <div class="container">
        <a href="{{ route('home') }}" class="logo">Ferra<span>Kora</span></a>
        <nav class="menu">
            <a href="{{ route('home') }}" @class(['ativo' => request()->routeIs('home')])>Início</a>
            <a href="{{ route('produtos.index') }}" @class(['ativo' => request()->routeIs('produtos.*')])>Produtos</a>
            <a href="{{ route('sobre') }}" @class(['ativo' => request()->routeIs('sobre')])>Sobre</a>
        </nav>
    </div>
</header>
