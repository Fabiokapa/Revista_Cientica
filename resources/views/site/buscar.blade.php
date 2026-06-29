<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vanguarda Académica — Pesquisa de Artigos</title>

    <link href="{{ asset('assets/img/logo_VA.png') }}" rel="icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
</head>
<body>

    @include('components.header')

    <main class="main">
        <section class="section">
            <div class="container">

                <h2 class="mb-2" style="color:#ffbb70;">Pesquisa de Artigos</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-4">
                        <li class="breadcrumb-item"><a href="{{ route('site.index') }}">Início</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Pesquisa</li>
                    </ol>
                </nav>

                <!-- Formulário de pesquisa -->
                <div class="card shadow-sm border-0 mb-5">
                    <div class="card-body p-4">
                        <form class="row g-3" method="GET" action="{{ route('site.buscar') }}">

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Título</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="bi bi-file-text text-muted"></i>
                                    </span>
                                    <input type="text" class="form-control"
                                           name="titulo" value="{{ request('titulo') }}"
                                           placeholder="Palavra no título">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Autor</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="bi bi-person text-muted"></i>
                                    </span>
                                    <input type="text" class="form-control"
                                           name="autor" value="{{ request('autor') }}"
                                           placeholder="Nome do autor">
                                </div>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label fw-semibold">Ano</label>
                                <input type="number" class="form-control"
                                       name="ano" min="2000" max="2100"
                                       value="{{ request('ano') }}"
                                       placeholder="2024">
                            </div>

                            <div class="col-md-2">
                                <label class="form-label fw-semibold">Volume</label>
                                <input type="number" class="form-control"
                                       name="volume" value="{{ request('volume') }}"
                                       placeholder="Ex: 1">
                            </div>

                            <div class="col-12 d-flex gap-2">
                                <button type="submit"
                                        class="btn text-white px-4"
                                        style="background-color:#011835;">
                                    <i class="bi bi-search me-1"></i> Pesquisar
                                </button>
                                @if(request()->hasAny(['titulo','autor','ano','volume']))
                                    <a href="{{ route('site.buscar') }}"
                                       class="btn btn-outline-secondary">
                                        <i class="bi bi-x-circle me-1"></i> Limpar
                                    </a>
                                @endif
                            </div>

                        </form>
                    </div>
                </div>

                <!-- Resultados -->
                @if(request()->hasAny(['titulo','autor','ano','volume']))
                    <h4 class="mb-3" style="color:#ffbb70;">
                        Resultados
                        @if($artigos->total() > 0)
                            <span class="fs-6 text-muted fw-normal">— {{ $artigos->total() }} artigo(s) encontrado(s)</span>
                        @endif
                    </h4>

                    <div class="row g-4">
                        @forelse($artigos as $artigo)
                            <div class="col-md-6">
                                <div class="card h-100 shadow-sm border-0">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $artigo->titulo }}</h5>
                                        @if($artigo->edicao)
                                            <p class="card-text text-muted small mb-1">
                                                <i class="bi bi-book me-1"></i>
                                                Ano {{ $artigo->edicao->ano }}
                                                &nbsp;·&nbsp; Vol. {{ $artigo->edicao->volume_numero }}
                                                &nbsp;·&nbsp; N.º {{ $artigo->edicao->numero }}
                                            </p>
                                        @endif
                                        @if($artigo->resumo)
                                            <p class="card-text text-muted small">
                                                {{ Str::limit($artigo->resumo, 100) }}
                                            </p>
                                        @endif
                                    </div>
                                    <div class="card-footer bg-white border-0 text-end">
                                        <a href="{{ route('site.artigo', $artigo->id) }}"
                                           class="btn btn-sm text-white"
                                           style="background:#011835;">
                                            <i class="bi bi-eye me-1"></i> Ver artigo
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-info d-flex align-items-center gap-2">
                                    <i class="bi bi-info-circle-fill"></i>
                                    Nenhum artigo encontrado para os critérios indicados.
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-4">
                        {{ $artigos->withQueryString()->links() }}
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-search fs-1 d-block mb-3" style="color:#d0d5dd;"></i>
                        <p class="mb-0">Utilize o formulário acima para pesquisar artigos.</p>
                    </div>
                @endif

            </div>
        </section>
    </main>

    @include('components.footer')

    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>
