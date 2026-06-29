@extends('layouts.app_admin')
@section('admin_autores')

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
                        <h2 class="page-title">Autores</h2>
                        <p class="page-subtitle">Gerencie os autores registados na revista</p>
                    </div>
                    @auth
                        @if (Auth::user()->tipo === 'editor_chefe')
                            <a href="{{ route('painel.autor.create') }}" class="btn-custom">
                                <i class="bi bi-plus-circle"></i> Novo autor
                            </a>
                        @endif
                    @endauth
                </div>

                <div class="table-responsive">
                <table id="tabelaAutores" class="js-datatable table align-middle table-striped table-hover w-100">
                    <thead class="table-light">
                        <tr>
                            <th data-priority="1">Nome</th>
                            <th data-priority="3">Email</th>
                            <th data-priority="2">Status</th>
                            <th data-priority="1">Acções</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($autor as $key => $value)
                            <tr>
                                <td>{{ $value->nome }}</td>
                                <td>{{ $value->email }}</td>
                                <td>
                                    @if ($value->ativo == '1')
                                        <span class="badge bg-success status-badge">Activo</span>
                                    @else
                                        <span class="badge bg-warning status-badge">Inativo</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditar{{ $value->id }}" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalDeletar{{ $value->id }}" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                        <a href="{{ route('autor.show', $value->id) }}" class="btn btn-sm btn-outline-secondary" title="Ver detalhes">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal Editar -->
                            <div class="modal fade" id="modalEditar{{ $value->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header card-header-dark">
                                            <h5 class="modal-title">Editar autor</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('painel.autor.update', $value->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Nome</label>
                                                    <input type="text" name="nome" class="form-control" value="{{ $value->nome }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Email</label>
                                                    <input type="email" name="email" class="form-control" value="{{ $value->email }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Telefone</label>
                                                    <input type="text" name="telefone" class="form-control" value="{{ $value->telefone }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Instituição</label>
                                                    <input type="text" name="instituicao" class="form-control" value="{{ $value->instituicao }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">País</label>
                                                    <input type="text" name="pais" class="form-control" value="{{ $value->pais }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Cidade</label>
                                                    <input type="text" name="cidade" class="form-control" value="{{ $value->cidade }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">ORCID</label>
                                                    <input type="text" name="orcid" class="form-control" value="{{ $value->orcid }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Currículo</label>
                                                    <input type="text" name="curriculo" class="form-control" value="{{ $value->curriculo }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Área</label>
                                                    <input type="text" name="area" class="form-control" value="{{ $value->area }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Conflito de Interesse</label>
                                                    <select name="conflito" class="form-select">
                                                        <option value="nenhum" {{ $value->conflito == 'nenhum' ? 'selected' : '' }}>Nenhum</option>
                                                        <option value="sim" {{ $value->conflito == 'sim' ? 'selected' : '' }}>Sim</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Estado</label>
                                                    <select name="ativo" class="form-select">
                                                        <option value="0" {{ $value->ativo == '0' ? 'selected' : '' }}>Inativo</option>
                                                        <option value="1" {{ $value->ativo == '1' ? 'selected' : '' }}>Activo</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Foto de Perfil</label>
                                                    <input type="file" class="form-control" name="foto_perfil" accept="image/*">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                <button type="submit" class="btn-custom btn-sm">Salvar</button>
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
                                            Tem certeza que deseja excluir o autor <strong>{{ $value->nome }}</strong>?
                                        </div>
                                        <form action="{{ route('autor.destroy', $value->id) }}" method="POST">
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
