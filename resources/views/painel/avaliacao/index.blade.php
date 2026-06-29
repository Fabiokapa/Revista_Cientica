@extends('layouts.app_admin')
@section('admin_revisores')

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
                        <h2 class="page-title">Todas as avaliações</h2>
                        <p class="page-subtitle">Gerencie as avaliações dos artigos da revista</p>
                    </div>
                </div>

                <div class="table-responsive">
                <table class="js-datatable table align-middle table-striped table-hover w-100">
                    <thead class="table-light">
                        <tr>
                            <th data-priority="1">Artigo</th>
                            <th data-priority="2">Status</th>
                            <th data-priority="3">Critério de relevância</th>
                            <th data-priority="1">Acções</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($avaliacao as $key => $value)
                            <tr>
                                <td><strong>{{ $value->artigo->titulo }}</strong></td>
                                <td>
                                    <span class="badge bg-secondary status-badge">{{ $value->status }}</span>
                                </td>
                                <td>{{ $value->criterio_relevancia ?? '—' }}</td>
                                <td class="d-flex gap-2">
                                    @auth
                                        @if (Auth::user()->tipo === 'editor_chefe' || Auth::user()->tipo === 'editor')
                                            <a href="{{ route('painel.avaliacao.avaliacao_editor', $value->artigo_id) }}"
                                               class="btn btn-sm btn-outline-primary"
                                               title="Avaliação do editor">
                                                <i class="bi bi-clipboard2-check"></i>
                                            </a>
                                        @endif
                                    @endauth

                                    @auth
                                        @if (Auth::user()->tipo === 'editor_chefe')
                                            <a href="{{ route('painel.avaliacao.avaliacao_edtor_chefe', $value->artigo->id) }}"
                                               class="btn btn-sm btn-outline-warning"
                                               title="Avaliação do editor-chefe">
                                                <i class="bi bi-check2-square"></i>
                                            </a>
                                        @endif
                                    @endauth
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        </main>
    </div>
@endsection
