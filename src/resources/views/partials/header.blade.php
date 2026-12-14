<header class="topo">
    <div class="container">
        <a href="{{ route('home') }}" class="logo">
            <img src="{{ asset('img/logo.svg') }}" alt="Logo da Loja">
            Ferra<span>Kora</span>
        </a>

        <button class="menu-botao" type="button" aria-label="Abrir Menu" aria-expanded="false" aria-controls="menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="menu" id="menu">
            <a href="{{ route('home') }}" @class(['ativo' => request()->routeIs('home')])>Início</a>
            <a href="{{ route('produtos.index') }}" @class(['ativo' => request()->routeIs('produtos.*')])>Produtos</a>
            <a href="{{ route('sobre') }}" @class(['ativo' => request()->routeIs('sobre')])>Sobre</a>
        </nav>
    </div>
</header>
