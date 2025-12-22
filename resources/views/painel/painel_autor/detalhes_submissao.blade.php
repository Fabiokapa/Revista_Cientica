@extends('layouts.app_admin')
@section('detalhes_submissao')

   <!-- Sidebar -->
   @include('components.sidebar_app')


    <!-- Main Content -->
    <div class="main-content">
    
    <!-- Topbar -->
    @include('components.topbar')

    <main class="content-area">

        <section class="section">
            <div class="container">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 style="color: #011835">Dados do artigo</h2>
                    </div>
        
                    <div class="card shadow rounded">
                        <div class="card-body">
                            <h3 class="card-title text-dark mb-3 fw-bold text-uppercase">{{ $artigo->titulo }}</h3>
        
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Autor:</strong> {{ $artigo->autor->nome ?? 'N/A' }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Email do autor:</strong> {{ $artigo->autor_email }}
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
                                <strong>Coautores:</strong>
                                <p>{{ $artigo->coautores ?: 'Nenhum' }}</p>
                            </div>
        
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <strong>Manuscrito:</strong><br>
                                    <a href="{{ asset('storage/' . $artigo->manuscrito) }}" target="_blank" class="btn btn-sm btn-outline-secondary mt-1">
                                        Ver Manuscrito
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <strong>Carta:</strong><br>
                                    <a href="{{ asset('storage/' . $artigo->carta) }}" target="_blank" class="btn btn-sm btn-outline-secondary mt-1">
                                        Ver Carta
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <strong>Outros Documentos:</strong><br>
                                    <a href="{{ asset('storage/' . $artigo->outros) }}" target="_blank" class="btn btn-sm btn-outline-secondary mt-1">
                                        Ver Outros
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

            </div>
        </section>
    </main>
@endsection