@extends('layouts.app_admin')
@section('detalhes_submissao')

    @include('components.sidebar_app')

    <div class="main-content">
        @include('components.topbar')

        <main class="content-area">
            @include('components.alert')

            <section class="section">
                <div class="container">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 style="color: #011835">Dados do artigo</h2>
                        <a href="{{ route('painel.painel_autor.minhas_submicoes') }}"
                           class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Voltar
                        </a>
                    </div>

                    <div class="card shadow rounded p-2">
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
                                    @php
                                        $badgeMap = [
                                            'aprovado'  => 'success',
                                            'aceito'    => 'success',
                                            'rejeitado' => 'danger',
                                            'revisão'   => 'info',
                                            'publicado' => 'dark',
                                            'editado'   => 'primary',
                                            'submetido' => 'warning',
                                        ];
                                        $cor = $badgeMap[strtolower($artigo->status)] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $cor }}">{{ ucfirst($artigo->status ?? 'Indefinido') }}</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <strong>Resumo</strong>
                                <p class="text-muted mt-2">{{ $artigo->resumo }}</p>
                            </div>

                            {{-- Coautores --}}
                            <div class="mb-3">
                                <strong>Coautores</strong>
                                @php $coautores = $artigo->coautores ?? collect(); @endphp
                                @if($coautores->isEmpty())
                                    <p class="text-muted mt-1 mb-0">Nenhum</p>
                                @else
                                    <ul class="mt-1 mb-0">
                                        @foreach($coautores as $coautor)
                                            <li>{{ $coautor->nome }} &lt;{{ $coautor->email }}&gt;</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <strong>Manuscrito</strong><br>
                                    @if($artigo->manuscrito)
                                        <a href="{{ asset('storage/' . $artigo->manuscrito) }}" target="_blank"
                                           class="btn btn-sm btn-outline-secondary mt-1">Ver Manuscrito</a>
                                    @else
                                        <span class="text-muted small">Não enviado</span>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <strong>Carta</strong><br>
                                    @if($artigo->carta)
                                        <a href="{{ asset('storage/' . $artigo->carta) }}" target="_blank"
                                           class="btn btn-sm btn-outline-secondary mt-1">Ver Carta</a>
                                    @else
                                        <span class="text-muted small">Não enviada</span>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <strong>Outros Documentos</strong><br>
                                    @php $outros = is_array($artigo->outros) ? $artigo->outros : []; @endphp
                                    @if(count($outros) > 0)
                                        @foreach($outros as $index => $caminho)
                                            <a href="{{ asset('storage/' . $caminho) }}" target="_blank"
                                               class="btn btn-sm btn-outline-secondary mt-1 d-block">
                                                Documento {{ $index + 1 }}
                                            </a>
                                        @endforeach
                                    @else
                                        <span class="text-muted small">Não enviados</span>
                                    @endif
                                </div>
                            </div>

                            @if($artigo->parecer_editor)
                                <div class="alert alert-info mt-2">
                                    <strong>Parecer editorial:</strong>
                                    <p class="mb-0 mt-1">{{ $artigo->parecer_editor }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
@endsection
