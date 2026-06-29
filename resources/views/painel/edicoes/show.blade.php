@extends('layouts.app_admin')
@section('admin_edicoes')

    <!-- Sidebar -->
    @include('components.sidebar')
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        @include('components.topbar_app')

        <!-- Alertas -->
        @include('components.alert')

        <!-- Content Area -->
        <main class="content-area">
            <div class="container">
                <!-- Page Header -->
                <div class="page-header-row">
                    <div>
                        <h2 class="page-title">Detalhes da Edição</h2>
                        <p class="page-subtitle">Informações e artigos desta edição</p>
                    </div>
                    <a href="{{ route('edicoes.index') }}" class="btn-custom">
                        <i class="bi bi-arrow-left"></i> Todas as edições
                    </a>
                </div>

                <!-- Card com detalhes -->
                <div class="card border-0 shadow-sm mb-4 rounded-3">
                    <div class="card-header card-header-dark rounded-top">
                        <i class="bi bi-journal-text me-2"></i>Informações da Edição
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <span class="info-label">Volume</span>
                                <span class="info-value">{{ $edicao->volume }}</span>
                            </div>
                            <div class="col-md-3">
                                <span class="info-label">Número</span>
                                <span class="info-value">{{ $edicao->numero }}</span>
                            </div>
                            <div class="col-md-3">
                                <span class="info-label">Ano</span>
                                <span class="info-value">{{ $edicao->ano }}</span>
                            </div>
                            <div class="col-md-3">
                                <span class="info-label">Data de Publicação</span>
                                <span class="info-value">{{ \Carbon\Carbon::parse($edicao->data_publicacao)->format('d/m/Y') }}</span>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <span class="info-label">Revista</span>
                                <span class="info-value">{{ $edicao->revista->titulo ?? 'N/A' }}</span>
                            </div>
                            <div class="col-md-6">
                                <span class="info-label">Criada em</span>
                                <span class="info-value">{{ \Carbon\Carbon::parse($edicao->created_at)->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>

                        @if($edicao->capa)
                            <div class="mt-3">
                                <span class="info-label">Capa da Edição</span>
                                <div class="mt-2">
                                    <img src="{{ asset('imagens/capas/' . $edicao->capa) }}" alt="Capa da edição"
                                         class="img-fluid rounded shadow-sm" style="max-height: 220px;">
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Lista de artigos -->
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header card-header-dark rounded-top">
                        <i class="bi bi-file-earmark-text me-2"></i>Artigos desta edição
                        <span class="badge bg-light text-dark ms-2">{{ $edicao->artigos->count() }}</span>
                    </div>

                    @if($edicao->artigos->count() > 0)
                        <table class="js-datatable table table-striped table-hover align-middle w-100 mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th data-priority="1">Título</th>
                                    <th data-priority="2">Autor</th>
                                    <th data-priority="1">Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($edicao->artigos as $artigo)
                                    <tr>
                                        <td><strong>{{ $artigo->titulo }}</strong></td>
                                        <td>{{ $artigo->autor_nome }}</td>
                                        <td>
                                            @if($artigo->status === 'aceito')
                                                <span class="badge bg-success status-badge">Aprovado</span>
                                            @elseif($artigo->status === 'submetido')
                                                <span class="badge bg-warning text-dark status-badge">Pendente</span>
                                            @else
                                                <span class="badge bg-secondary status-badge">{{ ucfirst($artigo->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="card-body empty-state">
                            <div class="empty-state-icon"><i class="bi bi-file-earmark-x"></i></div>
                            <p class="text-muted">Nenhum artigo foi vinculado a esta edição.</p>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
@endsection
