@extends('layouts.app_site')

@section('edicoes')
    <main class="main">
        <section class="section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <h2 class="mb-2" style="color:#ffbb70;">Edições da revista</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-4">
                        <li class="breadcrumb-item"><a href="{{ route('site.index') }}">Início</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edições</li>
                    </ol>
                </nav>

                <div class="row g-3 mb-5" id="cards-edicoes">
                    @forelse ($edicoes as $item)
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <div class="card shadow-sm border-0" style="border-radius:10px;overflow:hidden;">

                                <!-- Capa compacta -->
                                <div style="position:relative;">
                                    <img src="{{ asset('storage/' . $item->banner_edicao) }}"
                                         class="card-img-top"
                                         alt="Capa da Edição {{ $item->numero }}"
                                         style="height:160px;object-fit:cover;object-position:center top;">
                                    <span class="badge position-absolute"
                                          style="bottom:8px;left:8px;background:#011835;color:#ffbb70;font-size:.75rem;">
                                        N.º {{ $item->numero }} · {{ $item->ano }}
                                    </span>
                                </div>

                                <div class="card-body p-3">
                                    <h6 class="card-title mb-2" style="color:#011835;font-size:.9rem;font-weight:700;">
                                        {{ $item->volume }} {{ $item->volume_numero }}
                                    </h6>

                                    @if($item->artigos->isNotEmpty())
                                        <ul class="list-unstyled mb-3" style="font-size:.8rem;">
                                            @foreach($item->artigos->take(3) as $artigo)
                                                <li class="mb-1 d-flex align-items-start gap-1">
                                                    <i class="bi bi-file-text text-muted mt-1" style="font-size:.75rem;flex-shrink:0;"></i>
                                                    <a href="{{ route('site.artigo', $artigo->id) }}"
                                                       class="text-decoration-none"
                                                       style="color:#344054;line-height:1.4;">
                                                        {{ Str::limit($artigo->titulo, 45) }}
                                                    </a>
                                                </li>
                                            @endforeach
                                            @if($item->artigos->count() > 3)
                                                <li class="text-muted" style="font-size:.78rem;">
                                                    + {{ $item->artigos->count() - 3 }} artigo(s)
                                                </li>
                                            @endif
                                        </ul>
                                    @else
                                        <p class="text-muted mb-3" style="font-size:.8rem;">Sem artigos publicados.</p>
                                    @endif

                                    <a href="{{ route('site.editorial', $item->id) }}"
                                       class="btn btn-sm w-100 text-white"
                                       style="background:#011835;border-radius:6px;font-size:.82rem;">
                                        <i class="bi bi-book me-1"></i> Editorial
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-info">Nenhuma edição disponível de momento.</div>
                        </div>
                    @endforelse
                </div>

                <!-- Destaques globais -->
                @if($recomendado || $maisLidos->isNotEmpty())
                    <h3 class="mb-4 mt-2" style="color:#ffbb70;">Destaques da Revista</h3>
                    <div class="row g-4 mb-5">

                        @if($recomendado)
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 shadow-sm animate__animated animate__fadeInUp item_artigo">
                                    <div class="card-body">
                                        <span class="badge mb-2" style="background-color:#011835;">Recomendado</span>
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
                @endif

            </div>
        </section>
    </main>
@endsection
