<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $artigo->titulo }} – Vanguarda Académica</title>

    <link href="{{ asset('assets/img/logo_VA.png') }}" rel="icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">

    <style>
        .meta-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #f0f2f5;
            border-radius: 20px;
            padding: 4px 12px;
            font-size: .82rem;
            color: #344054;
        }
        .meta-chip i { color: #011835; }

        .keywords-wrap { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
        .kw-badge {
            background: #e8edf3;
            color: #011835;
            border-radius: 4px;
            padding: 3px 10px;
            font-size: .82rem;
            font-weight: 500;
        }

        .share-bar {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }
        .share-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 6px;
            font-size: .85rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: opacity .2s;
        }
        .share-btn:hover { opacity: .85; }
        .share-btn.linkedin { background:#0077b5; color:#fff; }
        .share-btn.twitter  { background:#000;    color:#fff; }
        .share-btn.copy     { background:#f0f2f5; color:#344054; }

        .section-divider {
            border: none;
            border-top: 2px solid #f0f2f5;
            margin: 28px 0;
        }

        .download-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: #011835;
            color: #ffbb70;
            border-radius: 6px;
            font-size: .9rem;
            font-weight: 600;
            text-decoration: none;
            transition: opacity .2s;
        }
        .download-btn:hover { opacity: .88; color: #ffbb70; }
    </style>
</head>
<body>

    @include('components.header')

    <main class="main">
        <section class="section">
            <div class="container">

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-3">
                        <li class="breadcrumb-item"><a href="{{ route('site.index') }}">Início</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('site.edicoes') }}">Edições</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Artigo</li>
                    </ol>
                </nav>

                <!-- Título -->
                <h2 class="mb-3 fw-bold" style="color:#ffbb70;">{{ $artigo->titulo }}</h2>

                <!-- Meta chips: autores, data, área, acessos, downloads -->
                <div class="d-flex flex-wrap gap-2 mb-3">

                    <span class="meta-chip">
                        <i class="bi bi-person"></i>
                        {{ $artigo->autor->nome ?? $artigo->autor_nome ?? 'Autor não informado' }}
                        @if($coautores->isNotEmpty())
                            <span class="text-muted">+ {{ $coautores->count() }} coautor(es)</span>
                        @endif
                    </span>

                    @if($artigo->data_publicacao)
                        <span class="meta-chip">
                            <i class="bi bi-calendar-check"></i>
                            Publicado em {{ $artigo->data_publicacao->format('d/m/Y') }}
                        </span>
                    @elseif($artigo->data_submissao)
                        <span class="meta-chip">
                            <i class="bi bi-calendar"></i>
                            Submetido em {{ $artigo->data_submissao->format('d/m/Y') }}
                        </span>
                    @endif

                    @if($artigo->area)
                        <span class="meta-chip">
                            <i class="bi bi-journal-bookmark"></i>
                            {{ $artigo->area }}
                        </span>
                    @endif

                    <span class="meta-chip">
                        <i class="bi bi-eye"></i>
                        {{ number_format($artigo->acessos ?? 0, 0, ',', '.') }} acessos
                    </span>

                    @if($artigo->downloads)
                        <span class="meta-chip">
                            <i class="bi bi-download"></i>
                            {{ number_format($artigo->downloads, 0, ',', '.') }} downloads
                        </span>
                    @endif

                    @if($artigo->citacoes)
                        <span class="meta-chip">
                            <i class="bi bi-quote"></i>
                            {{ $artigo->citacoes }} citação(ões)
                        </span>
                    @endif

                </div>

                <!-- Coautores expandido -->
                @if($coautores->isNotEmpty())
                    <p class="mb-3 text-muted small">
                        <strong style="color:#011835;">Coautores:</strong>
                        {{ $coautores->pluck('nome')->join(', ') }}
                    </p>
                @endif

                <hr class="section-divider">

                <!-- Resumo -->
                <div class="mb-4">
                    <h4 style="color:#011835;">Resumo</h4>
                    <p style="text-align:justify; line-height:1.8;">{{ $artigo->resumo }}</p>
                </div>

                <!-- Palavras-chave -->
                @php
                    $kws = collect();
                    if ($artigo->palavras) {
                        $kws = $kws->merge(array_filter(array_map('trim', explode(',', $artigo->palavras))));
                    }
                    if ($artigo->keywords) {
                        $kws = $kws->merge(array_filter(array_map('trim', explode(',', $artigo->keywords))));
                    }
                    $kws = $kws->unique()->values();
                @endphp
                @if($kws->isNotEmpty())
                    <div class="mb-4">
                        <strong style="color:#011835; font-size:.9rem;">Palavras-chave:</strong>
                        <div class="keywords-wrap mt-1">
                            @foreach($kws as $kw)
                                <span class="kw-badge">{{ $kw }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Introdução -->
                @if($artigo->introducao)
                    <hr class="section-divider">
                    <div class="mb-4">
                        <h4 style="color:#ffbb70;">Introdução</h4>
                        <p style="text-align:justify; line-height:1.8;">{{ $artigo->introducao }}</p>
                    </div>
                @endif

                <hr class="section-divider">

                <!-- Acções: download + partilha -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                    <a href="{{ route('site.artigo.download', $artigo->id) }}" class="download-btn">
                        <i class="bi bi-file-earmark-pdf"></i> Descarregar PDF
                    </a>

                    <div class="share-bar">
                        <span class="text-muted small me-1">Partilhar:</span>

                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}"
                           target="_blank" rel="noopener" class="share-btn linkedin">
                            <i class="bi bi-linkedin"></i> LinkedIn
                        </a>

                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($artigo->titulo) }}"
                           target="_blank" rel="noopener" class="share-btn twitter">
                            <i class="bi bi-twitter-x"></i> X
                        </a>

                        <button type="button" class="share-btn copy" id="copyLinkBtn"
                                onclick="copyLink(this)" title="Copiar link">
                            <i class="bi bi-link-45deg"></i> Copiar link
                        </button>
                    </div>

                </div>

            </div>
        </section>
    </main>

    @include('components.footer')

    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script>
        function copyLink(btn) {
            navigator.clipboard.writeText(window.location.href).then(function () {
                var orig = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check-lg"></i> Copiado!';
                btn.style.background = '#d1fae5';
                btn.style.color = '#065f46';
                setTimeout(function () {
                    btn.innerHTML = orig;
                    btn.style.background = '';
                    btn.style.color = '';
                }, 2000);
            });
        }
    </script>

</body>
</html>
