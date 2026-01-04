@extends('layouts.app_admin')
@section('admin_detalhes_artigo')


    <!-- Sidebar -->
    @include('components.sidebar')


    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        @include('components.topbar_app')

        <!-- Content Area -->
        <main class="content-area">
            <section>
                <div class="container">
                    <!-- Page Header -->
                    <div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="page-title">Dados do artigo</h2>
                                <p class="page-subtitle">Visualize os dados do artigo aqui</p>
                            </div>
                        </div>
                    </div>
        
                    <div class="card shadow rounded">
                        <div class="card-body">
                            <div class="row">
                                <!-- Coluna Esquerda: Dados -->
                                <div class="col-md-8 border-end p-5">
                                    <h3 class="card-title text-dark mb-3 fw-bold text-uppercase">{{ $artigo->titulo }}</h3>
        
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <strong>Autor:</strong> {{ $artigo->autor->nome ?? 'N/A' }}
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Email do Autor:</strong> {{ $artigo->autor_email }}
                                        </div>
                                    </div>
        
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <strong>Área:</strong> {{ $artigo->area }}
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Status:</strong>
                                            @switch(strtolower($artigo->status))
                                                @case('aprovado')
                                                    <span class="badge bg-success status-badge">{{ ucfirst($artigo->status) }}</span>
                                                @break
        
                                                @case('rejeitado')
                                                    <span class="badge bg-danger status-badge">{{ ucfirst($artigo->status) }}</span>
                                                @break
        
                                                @case('revisão')
                                                    <span class="badge bg-info status-badge">{{ ucfirst($artigo->status) }}</span>
                                                @break
        
                                                @case('avaliação')
                                                    <span class="badge bg-primary status-badge">{{ ucfirst($artigo->status) }}</span>
                                                @break
        
                                                @case('submetido')
                                                    <span class="badge bg-warning status-badge">{{ ucfirst($artigo->status) }}</span>
                                                @break
        
                                                @default
                                                    <span class="badge bg-secondary status-badge">{{ ucfirst($artigo->status ?? 'Indefinido') }}</span>
                                        @endswitch
                                        </div>
                                    </div>
        
                                    <div class="mb-3">
                                        <strong>Resumo</strong>
                                        <p class="text-muted mt-2">{{ $artigo->resumo }}</p>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <strong>Originalidade</strong>
                                            <br/>
                                            @if($artigo->originalidade == 1)
                                                Sim
                                            @elseif($artigo->originalidade == 0)
                                                Não
                                            @else
                                                Não disponível
                                            @endif
                                        </div>
                                    </div>
        
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <strong>Coautores</strong>
                                            <p>{{ $artigo->coautores ?: 'Nenhum' }}</p>
                                        </div>

                                        @auth
                                            @if((Auth::user()->tipo === 'editor_chefe' || Auth::user()->tipo === 'revisor_externo'))
                                            <div class="col-md-6">
                                                <strong>Revisor Interno</strong>
                                                <p>{{ $revisor_interno->name ?? 'Nenhum' }}</p>
                                            </div>
                                            @endif
                                        @endauth
                                    </div>

                                    <!-- informações para editores e revisores -->
                                    <div class="row mb-3">
                                        @auth
                                            @if((Auth::user()->tipo === 'editor_chefe' || Auth::user()->tipo === 'revisor'))
                                                <div class="col-md-6">
                                                    <strong>Revisor</strong>
                                                    <p>{{ $revisor_cientifico->name ?? 'Nenhum' }}</p>
                                                </div>
                                            @endif
                                        @endauth
                
                                        @auth
                                        @if((Auth::user()->tipo === 'editor_chefe' || Auth::user()->tipo === 'editor'))
                                            <div class="col-md-6">
                                                <strong>Editor</strong>
                                                <p>
                                                    {{ $editor_cientifico->name ?? 'Nenhum' }}
                                                </p>
                                            </div>
                                        @endif
                                        @endauth
                                    </div>

                                    <div class="row mb-3">            
                                        <div class="col-md-6">
                                            <strong>Data Submissão</strong>
                                            <p>
                                                {{ $artigo->data_submissao ?? 'Nenhum' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
        
                                <!-- Coluna Direita: Botões de Documentos -->
                                <div class="col-md-4 d-flex flex-column gap-3 p-5">
                                    <button class="btn w-100" style="background: #011835; color: white" data-bs-toggle="offcanvas" data-bs-target="#verManuscrito">
                                        Ver manuscrito
                                    </button>
                                    <button class="btn w-100" style="background: #011835; color: white" data-bs-toggle="offcanvas" data-bs-target="#verCarta">
                                        Ver carta
                                    </button>
                                    <button class="btn w-100" style="background: #011835; color: white" data-bs-toggle="offcanvas" data-bs-target="#verOutros">
                                        Ver outros documentos
                                    </button>
        
                                    @auth
                                        @if (Auth::user()->tipo === 'revisor')
                                            <a href="{{ route('painel.avaliacao.avaliacao_revisor', $artigo->id) }}" class="btn text-white mt-auto" style="background-color:#011835;">
                                                Revisar artigo
                                            </a>
                                        @endif
                                    @endauth

                                    @auth
                                        @if (Auth::user()->tipo === 'revisor_externo')
                                            <a href="{{ route('painel.avaliacao.avaliacao_revisorexterno', $artigo->id) }}" class="btn text-white mt-auto" style="background-color:#011835;">
                                                Revisar artigo
                                            </a>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        
            <!-- Offcanvas Manuscrito -->
            <div class="offcanvas offcanvas-end w-75" tabindex="-1" id="verManuscrito">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Manuscrito</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body">
                    <iframe src="{{ asset('storage/' . $artigo->manuscrito) }}" width="100%" height="600px"></iframe>
                </div>
            </div>
        
            <!-- Offcanvas Carta -->
            <div class="offcanvas offcanvas-end w-75" tabindex="-1" id="verCarta">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Carta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body">
                    <iframe src="{{ asset('storage/' . $artigo->carta) }}" width="100%" height="600px"></iframe>
                </div>
            </div>
        
            <!-- Offcanvas Outros -->
            <div class="offcanvas offcanvas-end w-75" tabindex="-1" id="verOutros">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Outros Documentos</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body">
                    <iframe src="{{ asset('storage/' . $artigo->outros) }}" width="100%" height="600px"></iframe>
                </div>
            </div>
        </main>
    </div>
@endsection
