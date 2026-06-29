@extends('layouts.app_site')

@section('content')
    <main class="main">

        <!-- Edição Actual -->
        <section id="conteiner-edicao-atual" class="section dark-background">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row">

                    <!-- Coluna principal: artigos -->
                    <div class="col-lg-8">

                        <div class="edicao-atual-titulo">
                            <h1 class="mb-2 mb-lg-0">
                                Edição Actual —
                                {{ $edicaoAtual->volume ?? '..' }}
                                {{ $edicaoAtual->volume_numero ?? '..' }},
                                N{{ $edicaoAtual->numero ?? '..' }},
                                {{ $edicaoAtual->ano ?? '..' }}
                            </h1>
                            <p style="color:#011835;">
                                Revista Científica Multidisciplinar que promove a divulgação do conhecimento académico e científico.
                            </p>
                        </div>

                        <h4 class="edicao_sumario pt-2">Sumário</h4>

                        <div class="row row-cols-1 row-cols-md-2 g-4 mt-1">
                            @forelse ($artigos as $artigo)
                                <div class="col">
                                    <div class="card h-100 shadow-sm border-0">
                                        <div class="card-body">
                                            <h5 class="card-title">{{ $artigo->titulo }}</h5>
                                            <p class="card-text">
                                                <strong>Autor:</strong>
                                                {{ $artigo->autor->nome ?? $artigo->autor_nome ?? 'Não informado' }}
                                            </p>
                                            @if($artigo->resumo)
                                                <p class="card-text text-muted">
                                                    {{ Str::limit($artigo->resumo, 120) }}
                                                </p>
                                            @endif
                                        </div>
                                        <div class="card-footer bg-white border-0 text-end">
                                            <a href="{{ route('site.artigo', $artigo->id) }}"
                                               class="btn btn-sm text-white"
                                               style="background-color:#011835;">
                                                Ler artigo
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="alert alert-warning">Nenhum artigo disponível nesta edição.</div>
                                </div>
                            @endforelse
                        </div>

                        <a href="{{ route('site.edicoes') }}" class="btn btn_ed_ant mt-4">Ver edições anteriores</a>

                    </div>

                    <!-- Coluna lateral -->
                    <div class="col-lg-4" id="conteiner-busca">

                        <div class="card mb-4" id="card-boasvindas">
                            <div class="card-body">
                                <h4>Editorial</h4>
                                <p>Bem-vindo à edição actual da Vanguarda Académica. Nesta edição, destacamos a
                                    <strong>{{ $edicaoAtual->destaque ?? 'Vanguarda Académica' }}</strong>.
                                </p>
                                @if($edicaoAtual)
                                    <a href="{{ route('site.editorial', $edicaoAtual->id) }}">Ler editorial completo</a>
                                @endif
                            </div>
                        </div>

                        <div class="card" id="card-busca">
                            <div class="card-body">
                                <h4>Pesquisa de Artigos</h4>
                                <p>Pesquisar por título, autor, palavra-chave...</p>
                                <a href="{{ route('site.buscar') }}"
                                   class="btn text-white w-100"
                                   style="background-color:#011835;">
                                    Pesquisar
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- Artigos em destaque -->
        @if($recomendado || $maisLidos->isNotEmpty())
        <section id="destaques-artigos" class="section">
            <div class="container">
                <h3 class="mb-4">Artigos em destaque</h3>

                <div class="row g-4" id="destaque-item-artigos">

                    @if($recomendado)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm animate__animated animate__fadeInUp item_artigo">
                                <div class="card-body">
                                    <span class="badge mb-2">Recomendado</span>
                                    <h5 class="card-title">{{ $recomendado->titulo }}</h5>
                                    <p class="card-text">
                                        <strong>Autor:</strong>
                                        {{ $recomendado->autor->nome ?? $recomendado->autor_nome }}
                                    </p>
                                    <p class="card-text text-muted small">
                                        <i class="bi bi-eye me-1"></i>{{ number_format($recomendado->acessos, 0, ',', '.') }} acessos
                                    </p>
                                    <a href="{{ route('site.artigo', $recomendado->id) }}" class="btn">Ler artigo</a>
                                </div>
                            </div>
                        </div>
                    @endif

                    @foreach($maisLidos as $artigo)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-success animate__animated animate__fadeInUp animate__delay-1s">
                                <div class="card-body">
                                    <span class="badge bg-success mb-2">Mais Lido</span>
                                    <h5 class="card-title">{{ $artigo->titulo }}</h5>
                                    <p class="card-text">
                                        <strong>Autor:</strong>
                                        {{ $artigo->autor->nome ?? $artigo->autor_nome }}
                                    </p>
                                    <p class="card-text text-muted small">
                                        <i class="bi bi-eye me-1"></i>{{ number_format($artigo->acessos, 0, ',', '.') }} acessos
                                    </p>
                                    <a href="{{ route('site.artigo', $artigo->id) }}" class="btn btn-outline-success">Ler artigo</a>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </section>
        @endif

        <!-- Indexadores -->
        @if($indexadores->isNotEmpty())
        <section class="section">
            <div class="container">
                <h2 class="mb-4" style="color:#ffbb70;">Indexadores</h2>
                <div class="d-flex flex-wrap gap-3 align-items-center">
                    @foreach ($indexadores as $indexador)
                        <span class="badge bg-warning text-dark fs-6 px-3 py-2" style="font-weight:600;">
                            {{ $indexador->nome }}
                        </span>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

    </main>
@endsection
