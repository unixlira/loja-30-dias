<header class="topo">
    <div class="container">
        <a href="{{ route('home') }}" class="logo">
            <img src="{{ asset('img/logo.svg') }}" alt="Logo da Loja">
            Ferra<span>Kora</span>
        </a>

        {{-- Busca: um formulário GET que manda o texto para a vitrine em ?busca= --}}
        <form action="{{ route('produtos.index') }}" method="GET" class="busca" role="search">
            <input type="search" name="busca" value="{{ request('busca') }}" placeholder="O que você procura?" aria-label="Buscar produtos" maxlength="80">
            <button type="submit" aria-label="Buscar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
            </button>
        </form>

        <button class="menu-botao" type="button" aria-label="Abrir Menu" aria-expanded="false" aria-controls="menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="menu" id="menu">
            <a href="{{ route('home') }}" @class(['ativo' => request()->routeIs('home')])>Início</a>
            <a href="{{ route('produtos.index') }}" @class(['ativo' => request()->routeIs('produtos.*')])>Produtos</a>
            <a href="{{ route('sobre') }}" @class(['ativo' => request()->routeIs('sobre')])>Sobre</a>

            {{-- @auth: só para quem está logado; @else: para visitante --}}
            @auth
                <a href="{{ route('minha-conta') }}" @class(['conta-link', 'ativo' => request()->routeIs('minha-conta')])>Minha conta</a>
            @else
                <a href="{{ route('login') }}" @class(['conta-link', 'ativo' => request()->routeIs('login', 'cadastro')])>Entrar</a>
            @endauth
        </nav>
    </div>
</header>
