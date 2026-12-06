@extends('layouts.loja')

@section('titulo', 'Sobre')

@section('content')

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

@endsection
