@extends('layouts.app_admin')
@section('admin_edicoes')

    @include('components.sidebar')
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <div class="main-content">
        @include('components.topbar_app')

        <main class="content-area">
            @include('components.alert')
            <div class="container">
                <!-- Page Header -->
                <div class="page-header-row">
                    <div>
                        <h2 class="page-title">Todos os artigos</h2>
                        <p class="page-subtitle">Gerencie os artigos da revista aqui</p>
                    </div>
                    @auth
                        @if (Auth::user()->tipo === 'equipa_tecnica')
                            <a href="{{ route('artigos.create') }}" class="btn-custom">
                                <i class="bi bi-plus-circle"></i> Novo artigo
                            </a>
                        @endif
                    @endauth
                </div>

                <div class="table-responsive">
                <table id="tabelaArtigos" class="js-datatable table align-middle table-striped table-hover w-100">
                    <thead class="table-light">
                        <tr>
                            <th data-priority="1">Titulo</th>
                            <th data-priority="3">Autor</th>
                            <th data-priority="2">Status</th>
                            <th data-priority="1">Acções</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($artigos as $key => $value)
                            @php
                                $revisorExternoAtual = $value->revisores->first(fn($r) => $r->pivot->tipo === 'externo');
                                $revisorInternoAtual = $value->revisores->first(fn($r) => $r->pivot->tipo === 'interno');
                            @endphp
                            <tr>
                                <td><strong>{{ $value->titulo }}</strong></td>
                                <td>{{ $value->autor_nome }}</td>
                                <td>
                                    @switch(strtolower($value->status))
                                        @case('aprovado')
                                            <span class="badge bg-success status-badge">{{ ucfirst($value->status) }}</span>
                                        @break

                                        @case('rejeitado')
                                            <span class="badge bg-danger status-badge">{{ ucfirst($value->status) }}</span>
                                        @break

                                        @case('revisão')
                                            <span class="badge bg-info status-badge">{{ ucfirst($value->status) }}</span>
                                        @break

                                        @case('avaliação')
                                            <span class="badge bg-primary status-badge">{{ ucfirst($value->status) }}</span>
                                        @break

                                        @case('submetido')
                                            <span class="badge bg-warning status-badge">{{ ucfirst($value->status) }}</span>
                                        @break

                                        @default
                                            <span class="badge bg-secondary status-badge">{{ ucfirst($value->status ?? 'Indefinido') }}</span>
                                    @endswitch
                                </td>
                                <td class="d-flex flex-wrap gap-2">
                                    @auth
                                        @if (Auth::user()->tipo === 'editor_chefe')
                                            <button class="btn btn-sm btn-outline-secondary"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalRevisorExterno{{ $value->id }}"
                                                    title="Atribuir revisor externo">
                                                <i class="bi bi-person-check"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-primary"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalRevisor{{ $value->id }}"
                                                    title="Atribuir revisor interno">
                                                <i class="bi bi-person-plus"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-warning"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEditor{{ $value->id }}"
                                                    title="Atribuir editor">
                                                <i class="bi bi-person-gear"></i>
                                            </button>
                                        @endif
                                    @endauth

                                    @auth
                                        @if (Auth::user()->tipo === 'editor_chefe' || Auth::id() === $value->editor_id || $value->revisores->contains('id', Auth::id()))
                                            <a href="{{ route('artigos.show', $value->id) }}"
                                               class="btn btn-sm btn-outline-secondary"
                                               title="Ver artigo">
                                               <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('painel.avaliacao.show_avaliacao_ext', $value->id) }}"
                                               class="btn btn-sm btn-outline-secondary"
                                               title="Ver avaliação">
                                               <i class="bi bi-clipboard-pulse"></i>
                                            </a>
                                        @endif
                                    @endauth

                                    @auth
                                        @if (Auth::id() === $value->editor_id || Auth::user()->tipo === 'editor_chefe')
                                            <a href="{{ route('painel.avaliacao.avaliacao_editor', $value->id) }}"
                                               class="btn btn-sm btn-outline-secondary"
                                               title="Avaliar como editor">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endif
                                    @endauth
                                </td>
                            </tr>

                            <!-- Modal Atribuir Revisor Externo -->
                            <div class="modal fade" id="modalRevisorExterno{{ $value->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header card-header-dark">
                                            <h5 class="modal-title">
                                                <i class="bi bi-person-check me-2"></i>Atribuir Revisor Externo
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('artigos.atribuirRevisorExterno', $value->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <p class="text-muted small mb-3">
                                                    <i class="bi bi-file-earmark-text me-1"></i>
                                                    <strong>{{ \Illuminate\Support\Str::limit($value->titulo, 70) }}</strong>
                                                </p>
                                                @if ($revisorExternoAtual)
                                                    <div class="alert alert-info py-2 px-3 mb-3 small">
                                                        <i class="bi bi-info-circle me-1"></i>
                                                        Revisor externo actual: <strong>{{ $revisorExternoAtual->name }}</strong>
                                                    </div>
                                                @endif
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Revisor Externo</label>
                                                    <select name="revisor_externo_id" class="form-select" required>
                                                        <option value="">— Selecione —</option>
                                                        @foreach ($revisoresExterno as $revisor)
                                                            <option value="{{ $revisor->id }}"
                                                                {{ $revisorExternoAtual && $revisorExternoAtual->id === $revisor->id ? 'selected' : '' }}>
                                                                {{ $revisor->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                <button type="submit" class="btn-custom btn-sm">
                                                    <i class="bi bi-send me-1"></i>Atribuir e Notificar
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal Atribuir Revisor Interno -->
                            <div class="modal fade" id="modalRevisor{{ $value->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header card-header-dark">
                                            <h5 class="modal-title">
                                                <i class="bi bi-person-plus me-2"></i>Atribuir Revisor Interno
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('artigos.atribuirRevisor', $value->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <p class="text-muted small mb-3">
                                                    <i class="bi bi-file-earmark-text me-1"></i>
                                                    <strong>{{ \Illuminate\Support\Str::limit($value->titulo, 70) }}</strong>
                                                </p>
                                                @if ($revisorInternoAtual)
                                                    <div class="alert alert-info py-2 px-3 mb-3 small">
                                                        <i class="bi bi-info-circle me-1"></i>
                                                        Revisor interno actual: <strong>{{ $revisorInternoAtual->name }}</strong>
                                                    </div>
                                                @endif
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Revisor Interno</label>
                                                    <select name="revisor_id" class="form-select" required>
                                                        <option value="">— Selecione —</option>
                                                        @foreach ($revisores as $revisor)
                                                            <option value="{{ $revisor->id }}"
                                                                {{ $revisorInternoAtual && $revisorInternoAtual->id === $revisor->id ? 'selected' : '' }}>
                                                                {{ $revisor->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                <button type="submit" class="btn-custom btn-sm">
                                                    <i class="bi bi-send me-1"></i>Atribuir e Notificar
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal Atribuir Editor -->
                            <div class="modal fade" id="modalEditor{{ $value->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header card-header-dark">
                                            <h5 class="modal-title">
                                                <i class="bi bi-person-gear me-2"></i>Atribuir Editor
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('artigos.atribuirEditor', $value->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <p class="text-muted small mb-3">
                                                    <i class="bi bi-file-earmark-text me-1"></i>
                                                    <strong>{{ \Illuminate\Support\Str::limit($value->titulo, 70) }}</strong>
                                                </p>
                                                @if ($value->editor)
                                                    <div class="alert alert-info py-2 px-3 mb-3 small">
                                                        <i class="bi bi-info-circle me-1"></i>
                                                        Editor actual: <strong>{{ $value->editor->name }}</strong>
                                                    </div>
                                                @endif
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Editor Científico</label>
                                                    <select name="editor_id" class="form-select" required>
                                                        <option value="">— Selecione —</option>
                                                        @foreach ($editores as $editor)
                                                            <option value="{{ $editor->id }}"
                                                                {{ $value->editor_id === $editor->id ? 'selected' : '' }}>
                                                                {{ $editor->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                <button type="submit" class="btn-custom btn-sm">
                                                    <i class="bi bi-send me-1"></i>Atribuir e Notificar
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
                </div>{{-- /.table-responsive --}}
            </div>
        </main>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });

            // Loading state nos botões de atribuição dos modais
            document.querySelectorAll('.modal form').forEach(function (form) {
                form.addEventListener('submit', function () {
                    const btn = form.querySelector('button[type="submit"]');
                    if (!btn) return;
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>A processar...';
                    form.querySelectorAll('select').forEach(s => s.disabled = true);
                });
            });
        });
    </script>
@endsection
