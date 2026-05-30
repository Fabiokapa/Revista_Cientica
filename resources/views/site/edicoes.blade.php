@extends('layouts.app_site')

@section('edicoes')
    <main class="main">
            <section class="section">
                <div class="container" data-aos="fade-up" data-aos-delay="100">
                    <h2 class="mb-4" style="color: #ffbb70;">Edições da revista</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-transparent p-0 mb-4">
                            <li class="breadcrumb-item"><a href="{{route('site.index')}}">Início</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edições</li>
                        </ol>
                    </nav>
        
                <div class="row mb-5 gap-4" id="cards-edicoes">
                    @foreach ($edicoes as $item)
                        <div class="col-md-4 mb-4" id="card-edicao">
                            <div class="card shadow-sm h-100">
                                <img src="{{ asset('storage/'.$item->banner_edicao) }}" 
                                class="card-img-top" 
                                alt="Capa da Edição {{ $item->numero }}">

                                <div class="card-body">
                                    <h5 class="card-title">
                                        {{ $item->volume }} {{ $item->volume_numero }}, N. {{ $item->numero }}, {{ $item->ano }}
                                    </h5>
                                    <ul class="list-unstyled">
                                        @foreach($item->artigos as $artigo)
                                            <li>
                                                <a href="{{ url('artigos/'.$artigo->id) }}">*
                                                    {{ $artigo->titulo }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <a href="{{ url('editorial/'.$item->id) }}" class="btn btn-sm text-white" style="background:#011835">
                                        Editorial
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <!-- Fim dos cards de edições -->
        
                <!-- Destaques (globais, mais lidos da revista) -->
                @if($recomendado || $maisLidos->isNotEmpty())
                    <h3 class="mb-4 mt-5" style="color: #ffbb70;">Destaques da Revista</h3>
                    <div class="row g-4 mb-5" id="conteiner-edicao-destaques">
                        @if($recomendado)
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 shadow-sm animate__animated animate__fadeInUp item_artigo">
                                    <div class="card-body">
                                        <span class="badge mb-2" style="background-color: #011835;">Recomendado</span>
                                        <h5 class="card-title">{{ $recomendado->titulo }}</h5>
                                        <p class="card-text"><strong>Autor:</strong> {{ $recomendado->autor->nome ?? $recomendado->autor_nome }}</p>
                                        <p class="card-text"><strong>Acessos:</strong> {{ number_format($recomendado->acessos, 0, ',', '.') }}</p>
                                        <a href="{{ route('site.artigo', $recomendado->id) }}" class="btn">Ler Artigo</a>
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
                                        <p class="card-text"><strong>Autor:</strong> {{ $artigo->autor->nome ?? $artigo->autor_nome }}</p>
                                        <p class="card-text"><strong>Acessos:</strong> {{ number_format($artigo->acessos, 0, ',', '.') }}</p>
                                        <a href="{{ route('site.artigo', $artigo->id) }}" class="btn btn-outline-success">Ler Artigo</a>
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