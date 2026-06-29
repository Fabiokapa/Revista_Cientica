@extends('layouts.app_admin')
@section('admin_detalhes_autor')

    @include('components.sidebar')
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <div class="main-content">
        @include('components.topbar_app')
        @include('components.alert')

        <main class="content-area">
            <div class="container">

                <!-- Cabeçalho -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="page-title mb-0">Dados do autor</h2>
                        <p class="page-subtitle mb-0">Perfil detalhado do autor registado</p>
                    </div>
                    <a href="{{ route('painel.autor.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Todos os autores
                    </a>
                </div>

                <!-- Perfil -->
                <div class="card shadow-sm p-4 mb-4">
                    <div class="row align-items-start">

                        <!-- Foto -->
                        <div class="col-md-2 text-center mb-3 mb-md-0">
                            <img src="{{ $autor->foto_url }}"
                                 class="rounded-circle border"
                                 width="100" height="100"
                                 style="object-fit:cover;"
                                 alt="Foto de {{ $autor->nome }}">
                            <div class="mt-2">
                                @if($autor->ativo)
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-warning text-dark">Inactivo</span>
                                @endif
                            </div>
                        </div>

                        <!-- Dados pessoais -->
                        <div class="col-md-10">
                            <h4 style="color:#ffbb70;" class="mb-3">{{ $autor->nome }}</h4>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted small">Email</p>
                                    <p class="mb-0 fw-semibold">{{ $autor->email }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted small">Telefone</p>
                                    <p class="mb-0 fw-semibold">{{ $autor->telefone ?? '—' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted small">Instituição</p>
                                    <p class="mb-0 fw-semibold">{{ $autor->instituicao }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted small">Área científica</p>
                                    <p class="mb-0 fw-semibold">{{ $autor->area }}</p>
                                </div>
                                <div class="col-md-4">
                                    <p class="mb-1 text-muted small">País</p>
                                    <p class="mb-0 fw-semibold">{{ $autor->pais }}</p>
                                </div>
                                <div class="col-md-4">
                                    <p class="mb-1 text-muted small">Cidade</p>
                                    <p class="mb-0 fw-semibold">{{ $autor->cidade }}</p>
                                </div>
                                <div class="col-md-4">
                                    <p class="mb-1 text-muted small">ORCID</p>
                                    <p class="mb-0 fw-semibold">{{ $autor->orcid ?? '—' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted small">Conflito de interesses</p>
                                    <p class="mb-0">
                                        @if($autor->conflito)
                                            <span class="badge bg-danger">Declarado</span>
                                        @else
                                            <span class="badge bg-success">Nenhum</span>
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted small">Registado em</p>
                                    <p class="mb-0 fw-semibold">{{ $autor->created_at->format('d/m/Y') }}</p>
                                </div>
                                @if($autor->curriculo)
                                <div class="col-12">
                                    <p class="mb-1 text-muted small">Mini currículo</p>
                                    <p class="mb-0">{{ $autor->curriculo }}</p>
                                </div>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Artigos do autor -->
                <div class="card shadow-sm p-4">
                    <h5 class="mb-3" style="color:#011835;">
                        <i class="bi bi-file-earmark-text me-2"></i>
                        Artigos submetidos
                        <span class="badge bg-secondary ms-2">{{ $autor->artigos->count() }}</span>
                    </h5>

                    @if($autor->artigos->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Este autor ainda não submeteu nenhum artigo.
                        </div>
                    @else
                        @php
                            $badgeMap = [
                                'submetido'  => 'warning',
                                'avaliação'  => 'primary',
                                'revisão'    => 'info',
                                'aprovado'   => 'success',
                                'editado'    => 'secondary',
                                'Publicado'  => 'dark',
                                'Aceito'     => 'success',
                                'Rejeitado'  => 'danger',
                            ];
                        @endphp
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Título</th>
                                        <th>Área</th>
                                        <th>Status</th>
                                        <th>Submetido em</th>
                                        <th>Acções</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($autor->artigos as $artigo)
                                        <tr>
                                            <td><strong>{{ $artigo->titulo }}</strong></td>
                                            <td>{{ $artigo->area ?? '—' }}</td>
                                            <td>
                                                @php $cor = $badgeMap[$artigo->status] ?? 'secondary'; @endphp
                                                <span class="badge bg-{{ $cor }}">{{ ucfirst($artigo->status) }}</span>
                                            </td>
                                            <td>{{ optional($artigo->data_submissao)->format('d/m/Y') ?? '—' }}</td>
                                            <td>
                                                <a href="{{ route('artigos.show', $artigo->id) }}"
                                                   class="btn btn-sm btn-outline-secondary"
                                                   title="Ver artigo">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

            </div>
        </main>
    </div>
@endsection
