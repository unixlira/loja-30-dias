@extends('layouts.loja')

@section('titulo', 'Início')

@section('content')
    <section class="hero">
        <div class="container-fluid">
            <img
                class="image-fluid"
                src="{{ asset('/img/loja_ferramentas_mooca_perto_de_mim_hero.png') }}"
                alt="Imagem Inicial Homem ferramentas descritivo"
                width="100%"
            >
        </div>
    </section>
@endsection
