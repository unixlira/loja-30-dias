<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sobre a FerraKora</title>

    <style>
        :root {
            --laranja: #f26b1d;
            --laranja-escuro: #c9530f;
            --grafite: #1f2328;
            --cinza: #5b6470;
            --fundo: #f6f5f2;
            --branco: #ffffff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: var(--grafite);
            background: var(--fundo);
            line-height: 1.6;
        }

        a {
            color: inherit;
        }

        .container {
            max-width: 1040px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Topo */
        .topo {
            background: var(--grafite);
            color: var(--branco);
        }

        .topo .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
        }

        .logo {
            font-size: 1.4rem;
            font-weight: 800;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .logo span {
            color: var(--laranja);
        }

        .menu a {
            margin-left: 24px;
            text-decoration: none;
            opacity: 0.85;
        }

        .menu a:hover,
        .menu a.ativo {
            opacity: 1;
            color: var(--laranja);
        }

        /* Abertura */
        .abertura {
            background: var(--grafite);
            color: var(--branco);
            padding: 72px 0 88px;
            border-bottom: 6px solid var(--laranja);
        }

        .etiqueta {
            display: inline-block;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--laranja);
            margin-bottom: 16px;
        }

        .abertura h1 {
            font-size: clamp(2rem, 5vw, 3.2rem);
            line-height: 1.15;
            max-width: 720px;
            margin-bottom: 20px;
        }

        .abertura p {
            font-size: 1.15rem;
            max-width: 620px;
            color: #c9ced6;
        }

        /* Seções */
        section {
            padding: 72px 0;
        }

        h2 {
            font-size: 1.9rem;
            margin-bottom: 16px;
        }

        .historia {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 48px;
            align-items: start;
        }

        .historia p {
            color: var(--cinza);
            margin-bottom: 16px;
        }

        .destaque {
            background: var(--branco);
            border-left: 6px solid var(--laranja);
            padding: 32px;
            border-radius: 8px;
            font-size: 1.25rem;
            font-weight: 600;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
        }

        /* Cards */
        .valores {
            background: var(--branco);
        }

        .valores .intro {
            color: var(--cinza);
            max-width: 620px;
            margin-bottom: 40px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .card {
            background: var(--fundo);
            border-radius: 10px;
            padding: 28px;
            border-top: 4px solid var(--laranja);
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: translateY(-4px);
        }

        .card .icone {
            font-size: 2rem;
            margin-bottom: 12px;
        }

        .card h3 {
            font-size: 1.15rem;
            margin-bottom: 8px;
        }

        .card p {
            color: var(--cinza);
            font-size: 0.95rem;
        }

        /* Para quem */
        .para-quem ul {
            list-style: none;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px 32px;
            margin-top: 24px;
        }

        .para-quem li {
            padding-left: 30px;
            position: relative;
        }

        .para-quem li::before {
            content: "✔";
            position: absolute;
            left: 0;
            color: var(--laranja);
            font-weight: 700;
        }

        /* Chamada final */
        .chamada {
            background: var(--laranja);
            color: var(--branco);
            text-align: center;
        }

        .chamada p {
            font-size: 1.1rem;
            margin-bottom: 28px;
        }

        .botao {
            display: inline-block;
            background: var(--grafite);
            color: var(--branco);
            padding: 16px 36px;
            border-radius: 8px;
            font-weight: 700;
            text-decoration: none;
            transition: background 0.2s ease;
        }

        .botao:hover {
            background: #000;
        }

        /* Rodapé */
        .rodape {
            background: var(--grafite);
            color: #9aa3ad;
            text-align: center;
            padding: 28px 0;
            font-size: 0.9rem;
        }

        /* Celular */
        @media (max-width: 768px) {
            .historia,
            .cards,
            .para-quem ul {
                grid-template-columns: 1fr;
            }

            .menu a {
                margin-left: 14px;
                font-size: 0.9rem;
            }

            section {
                padding: 56px 0;
            }
        }
    </style>
</head>
<body>

    <header class="topo">
        <div class="container">
            <a href="{{ route('home') }}" class="logo">Ferra<span>Kora</span></a>
            <nav class="menu">
                <a href="{{ route('home') }}">Início</a>
                <a href="{{ route('produtos.index') }}">Produtos</a>
                <a href="{{ route('sobre') }}" class="ativo">Sobre</a>
            </nav>
        </div>
    </header>

    <section class="abertura">
        <div class="container">
            <span class="etiqueta">Sobre a FerraKora</span>
            <h1>A ferramenta certa faz o serviço sair do jeito que você imaginou.</h1>
            <p>
                A FerraKora nasceu para quem coloca a mão na massa: o profissional que vive de obra
                e quem resolve o conserto de casa no fim de semana.
            </p>
        </div>
    </section>

    <section>
        <div class="container historia">
            <div>
                <h2>Nossa história</h2>
                <p>
                    Tudo começou com uma pergunta simples: por que é tão difícil comprar uma boa
                    ferramenta pela internet? Descrição confusa, foto que não mostra nada e nenhuma
                    ajuda para escolher entre um modelo e outro.
                </p>
                <p>
                    Decidimos fazer diferente. Escolhemos cada produto pensando em quem vai usar,
                    explicamos para que serve sem complicar e entregamos rápido, porque obra parada
                    é dinheiro perdido.
                </p>
            </div>
            <div class="destaque">
                "Ferramenta boa não é a mais cara. É a que aguenta o serviço e cabe no seu bolso."
            </div>
        </div>
    </section>

    <section class="valores">
        <div class="container">
            <h2>Por que comprar na FerraKora</h2>
            <p class="intro">
                Três compromissos que valem em cada pedido, do parafuso à parafusadeira.
            </p>

            <div class="cards">
                <div class="card">
                    <div class="icone">🔧</div>
                    <h3>Produto testado</h3>
                    <p>
                        Só entra no catálogo o que aguenta uso de verdade. Se não serve para o
                        nosso dia a dia, não serve para o seu.
                    </p>
                </div>
                <div class="card">
                    <div class="icone">📦</div>
                    <h3>Entrega rápida</h3>
                    <p>
                        Pedido separado e despachado com cuidado, com rastreio do começo ao fim
                        para você saber quando chega.
                    </p>
                </div>
                <div class="card">
                    <div class="icone">💬</div>
                    <h3>Atendimento de gente</h3>
                    <p>
                        Ficou na dúvida entre dois modelos? Fale com a gente. Respondemos como
                        quem entende de obra, sem enrolação.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="para-quem">
        <div class="container">
            <h2>Para quem é a FerraKora</h2>
            <ul>
                <li>Pedreiros, eletricistas e marceneiros que precisam de ferramenta que não falha.</li>
                <li>Quem gosta de fazer os próprios reparos em casa.</li>
                <li>Quem está montando a primeira caixa de ferramentas.</li>
                <li>Empresas que querem equipar a equipe sem gastar à toa.</li>
            </ul>
        </div>
    </section>

    <section class="chamada">
        <div class="container">
            <h2>Bora pôr a mão na massa?</h2>
            <p>Veja as ferramentas que separamos para o seu próximo serviço.</p>
            <a href="{{ route('produtos.index') }}" class="botao">Ver produtos</a>
        </div>
    </section>

    <footer class="rodape">
        <div class="container">
            &copy; {{ date('Y') }} FerraKora. Loja de exemplo da série Loja Laravel em 30 dias.
        </div>
    </footer>

</body>
</html>
