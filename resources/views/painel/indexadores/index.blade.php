@extends('layouts.app_admin')
@section('indexadores')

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
                        <h2 class="page-title">Indexadores</h2>
                        <p class="page-subtitle">Gerencie os indexadores da revista</p>
                    </div>
                    @auth
                        @if (Auth::user()->tipo === 'editor_chefe')
                            <a href="{{ route('painel.indexadores.create') }}" class="btn-custom">
                                <i class="bi bi-plus-circle"></i> Novo indexador
                            </a>
                        @endif
                    @endauth
                </div>

                <div class="table-responsive">
                <table id="tabelaIndexadores" class="js-datatable table align-middle table-striped table-hover w-100">
                    <thead class="table-light">
                        <tr>
                            <th data-priority="1">Nome</th>
                            <th data-priority="1">Acções</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($indexadores as $key => $value)
                            <tr>
                                <td>{{ $value->nome }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditar{{ $value->id }}" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalDeletar{{ $value->id }}" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal Editar -->
                            <div class="modal fade" id="modalEditar{{ $value->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header card-header-dark">
                                            <h5 class="modal-title">Editar indexador</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('indexadores.update', $value->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Nome</label>
                                                    <input type="text" name="nome" class="form-control" value="{{ $value->nome }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Logo <span class="text-muted">(deixe em branco para manter)</span></label>
                                                    <input type="file" name="logo" class="form-control">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                <button type="submit" class="btn-custom btn-sm">Salvar alterações</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal Deletar -->
                            <div class="modal fade" id="modalDeletar{{ $value->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title">Confirmar Exclusão</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            Tem certeza que deseja excluir o indexador <strong>{{ $value->nome }}</strong>?
                                        </div>
                                        <form action="{{ route('indexadores.destroy', $value->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                <button type="submit" class="btn btn-danger">Excluir</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        </main>
    </div>
@endsection
