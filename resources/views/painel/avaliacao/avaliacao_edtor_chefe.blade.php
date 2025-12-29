@extends('layouts.app_admin')
@section('detalhes_avaliacao_artigo')

    <!-- Sidebar -->
@include('components.sidebar')

    <!-- Main Content -->
    <div class="main-content">

            <!-- Topbar -->
            @include('components.topbar_app')


            <br>


            <!-- Alertas -->
            @include('components.alert')

        <!-- Content Area -->
        <main class="content-area">
            <section>
                <div class="container">
                    <!-- Page Header -->
                    <div class="page-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="page-title">Decisões do editor-chefe</h2>
                                <p class="page-subtitle">Avaliação do artigo...</p>
                            </div>
                            <a href="{{ url()->previous() }}" class="btn text-white" style="background-color:#ffbb70;">
                                Voltar
                            </a>
                        </div>
                    </div>
            
                    <div class="card shadow rounded">
                        <div class="card-body">
                            <div class="row">
                                <!-- Coluna Esquerda: Dados do Artigo -->
                                <div class="col-md-8 border-end">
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
                                                    <span class="badge bg-success">{{ ucfirst($artigo->status) }}</span>
                                                    @break
                                                @case('rejeitado')
                                                    <span class="badge bg-danger">{{ ucfirst($artigo->status) }}</span>
                                                    @break
                                                @case('revisão')
                                                    <span class="badge bg-info text-dark">{{ ucfirst($artigo->status) }}</span>
                                                    @break
                                                @case('avaliação')
                                                    <span class="badge bg-primary">{{ ucfirst($artigo->status) }}</span>
                                                    @break
                                                @case('submetido')
                                                    <span class="badge bg-warning text-dark">{{ ucfirst($artigo->status) }}</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-secondary">{{ ucfirst($artigo->status ?? 'Indefinido') }}</span>
                                            @endswitch
                                        </div>
                                    </div>
        
                                    <div class="mb-3">
                                        <strong>Resumo:</strong>
                                        <p class="text-muted mt-2">{{ $artigo->resumo }}</p>
                                    </div>
        
                                    <div class="mb-3">
                                        <strong>Palavras-chave:</strong>
                                        <span class="text-secondary">{{ $artigo->palavras }}</span>
                                    </div>
        
                                    <div class="mb-3">
                                        <strong>Declaração de Originalidade:</strong>
                                        <p>
                                            @if($artigo->originalidade == 1)
                                                Sim
                                            @elseif($artigo->originalidade == 0)
                                                Não
                                            @else
                                                Não disponível
                                            @endif
                                        </p>
                                    </div>
        
                                    <div class="mb-3">
                                        <strong>Coautores:</strong>
                                        <p>{{ $artigo->coautores ?: 'Nenhum' }}</p>
                                    </div>
        
                                    <div class="mb-3">
                                        <strong>Avaliação revisor:</strong>
                                        <p>{{  $artigo->avaliacoes->last()->veredito_revisor ?? 'Nenhum' }}</p>
                                    </div>
                                </div>
                                
                                <!-- Coluna Direita: Formulário de Atualização -->
                                <div class="col-md-4">
                                    <!-- Coluna Direita: Botões de Documentos -->
                                    <div class=" d-flex flex-column gap-3">
                                        <button class="btn btn-outline-secondary w-100" data-bs-toggle="offcanvas" data-bs-target="#verManuscrito">
                                            Ver manuscrito
                                        </button>
                                        <button class="btn btn-outline-secondary w-100" data-bs-toggle="offcanvas" data-bs-target="#verCarta">
                                            Ver Carta
                                        </button>
                                        <button class="btn btn-outline-secondary w-100" data-bs-toggle="offcanvas" data-bs-target="#verOutros">
                                            Ver outros documentos
                                        </button>
                                    </div>
        
                                    <!-- Coluna Direita: Formulário de Atualização -->
                                    <form class="mt-5" action="{{ route('painel.avaliacao.finalizar', $artigo->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
        
                                        <div class="mb-3">
                                            <label for="status" class="form-label">Decisão do editor chefe</label>
                                            <select class="form-select" id="status" name="status" required>
                                                <option value="">-- Selecione --</option>
                                                <option value="Aceito" {{ $artigo->status == 'Aceito' ? 'selected' : '' }}>Aceito publicação</option>
                                            </select>
                                        </div>
        
                                        <button type="submit" class="btn w-100 text-white" style="background-color:#011835;">
                                            Finalizar
                                        </button>
                                    </form>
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
