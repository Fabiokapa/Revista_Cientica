@extends('layouts.app_site')

@section('content')
    <main class="main">
        <!-- Conteiner Edição Atual  -->
        <section id="conteiner-edicao-atual" class="section dark-background">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row">
                  <div class="col-lg-8">


                      <div class="edicao-atual-titulo">
                        <h1 class="mb-2 mb-lg-0"> Edição Actual - 
                            {{ ($edicaoAtual->volume ?? '..') }}

                            {{ ($edicaoAtual->volume_numero ?? '..')}}, 

                            N{{ $edicaoAtual->numero ?? '..' }}, 

                             {{ $edicaoAtual->ano ?? '..' }}
                        </h1>
                        
                          <nav aria-label="breadcrumb"><p style="color: #011835;">Revista Científica Multidisciplinar que promove a divulgação do conhecimento académico e científico.</p></nav>
                      </div>
    
                      <h4 class="edicao_sumario pt-2">Sumário</h4>
    
                      <ul class="list-group mb-4" id="edicao-artigos">
                          <li class="list-group-item">
                              @foreach ($artigos as $artigo)
                                    <strong>Artigo: </strong>{{ $artigo->titulo}}<br>
                              @endforeach
                          </li>
                      </ul>

                    <div class="row row-cols-1 row-cols-md-2 g-4 mt-3">
                        @forelse ($artigos as $artigo)

                            <div class="col">

                                <div class="card h-100 shadow-sm border-0">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $artigo->titulo }}</h5>

                                        <p class="card-text">
                                            <strong>Autores:</strong> 
                                            <strong>Autor:</strong> {{ $artigo->autor->nome ?? 'Autor não informado' }}
                                        </p>

                                        <p class="card-text text-muted">
                                            {{ Str::limit($artigo->resumo, 120) }}
                                        </p>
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

                    <a href="{{route('site.edicoes')}}" class="btn btn_ed_ant ">Ver edições anteriores</a>

                  </div>
    
                  <div class="col-lg-4" id="conteiner-busca">
                      <div class="card mb-4" id="card-boasvindas">
                          <div class="card-body">
                              <h4>Editorial</h4>
                              <p>Bem-vindo à edição actual da Vanguarda Acadêmica. Nesta edição, destacamos a <b>{{$edicaoAtual->destaque ?? 'Vanguarda Académica'}}</b></p>
                              @if($edicaoAtual)
                                <a href="{{ route('site.editorial', $edicaoAtual->id) }}">Ler editorial completo</a>
                             @endif
                          </div>
                      </div>
    
                      <div class="card" id="card-busca">
                          <div class="card-body">
                              <h4>Busca de Artigos</h4>
                              <p>Buscar por título, autor, palavra-chave...</p>
                              <a href="{{route('site.buscar')}}" class="btn text-white w-100" style="background-color: #011835;">Buscar</a>
                          </div>
                      </div>
                  </div>
                </div>
            </div>
        </section>
    
        <!-- Destaques: Artigos Mais Lidos | Artigos Mais Citados -->
        <section id="destaques-artigos" class="section">
            <div class="container">
                <h3 class="mb-4">Artigos em destaque</h3>
        
                <div class="row g-4" id="destaque-item-artigos">
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm animate__animated animate__fadeInUp item_artigo">
                            <div class="card-body">
                                <span class="badge mb-2">Recomendados</span>
                                <h5 class="card-title">Título do Artigo Científico</h5>
                                <p class="card-text"><strong>Autores:</strong> João Silva, Maria Oliveira</p>
                                <p class="card-text"><strong>Acessos:</strong> 2.300 | <strong>Citações:</strong> 45</p>
                                <a href="artigo1.html" class="btn">Ler Artigo</a>
                            </div>
                        </div>
                    </div>
        
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm border-success animate__animated animate__fadeInUp animate__delay-1s">
                            <div class="card-body">
                                    <span class="badge bg-success mb-2">Mais Citado</span>
                                    <h5 class="card-title">Outro Título de Artigo</h5>
                                    <p class="card-text"><strong>Autores:</strong> Carlos Souza, Ana Lima</p>
                                    <p class="card-text"><strong>Acessos:</strong> 1.800 | <strong>Citações:</strong> 60</p>
                                    <a href="#" class="btn btn-outline-success">Ler Artigo</a>
                            </div>
                        </div>
                    </div>
        
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm border-success animate__animated animate__fadeInUp animate__delay-1s">
                            <div class="card-body">
                                <span class="badge bg-success mb-2">Mais Citado</span>
                                <h5 class="card-title">Outro Título de Artigo</h5>
                                <p class="card-text"><strong>Autores:</strong> Carlos Souza, Ana Lima</p>
                                <p class="card-text"><strong>Acessos:</strong> 1.800 | <strong>Citações:</strong> 60</p>
                                <a href="#" class="btn btn-outline-success">Ler Artigo</a>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </section>

        <!-- Destaques: Todos os indexadores -->
        <section id="destaques-artigos" class="section">
            <div class="container">
                <h3 class="mb-4">Indexadores</h3>
                <div class="container">
                    <p>
                        <span class="badge bg-success badge-indexador">Latindex</span>
                        <span class="badge bg-primary badge-indexador">DOAJ</span>
                        <span class="badge bg-warning text-dark badge-indexador">Google Scholar</span>
                        <span class="badge bg-info text-dark badge-indexador">Redalyc</span>
                        <span class="badge bg-secondary badge-indexador">ROAD</span>
                        <span class="badge bg-danger badge-indexador">CrossRef</span>
                        <span class="badge bg-danger badge-indexador">Angoindex</span>
                        @foreach ($indexadores as $indexador) 
                            <span class="badge bg-info text-dark badge-indexador">{{$indexador->nome}}</span>
                        @endforeach
                    </p>
                </div>
            </div>
        </section>
    </main>
    
@endsection