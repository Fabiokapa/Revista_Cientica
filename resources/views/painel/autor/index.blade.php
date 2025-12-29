@extends('layouts.app_admin')
@section('admin_usuarios')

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
            <div class="container">

                <!-- Page Header -->
                <div class="page-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="page-title">Todos os autores</h2>
                            <p class="page-subtitle">Gerencie autores da revista aqui...</p>
                        </div>
                        @auth
                            @if (Auth::user()->tipo === 'editor_chefe')
                                <a href="{{route('painel.autor.create')}}" class="btn-custom"><i class="bi bi-plus-circle"></i> Novo autor</a>
                            @endif
                        @endauth
                    </div>
                </div>
            
                <div class="table-responsive">
                    <table id="tabelaAutores" class="table table-bordered align-middle table-bordered table-striped table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Nome</th>
                                <th>Email</th>
                                <th>Instituição</th>
                                <th>Acções</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($autor as $key => $value)
                                <tr>
                                    <td>{{ $value->nome }}</td>
                                    <td>{{ $value->email }}</td>
                                    <td>                 
                                        @if ($value->ativo == '1')
                                            <p class="badge bg-success status-badge">Activo</p>
                                        @else
                                            <p class="badge bg-success status-badge">Inativo</p>
                                        @endif
                                    </td>
                                    <td class="">
                                        <!-- Botões -->
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditar{{ $value->id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalDeletar{{ $value->id }}">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                        <a href="{{ route('autor.show', $value->id) }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>

                                <!-- Modal Editar -->
                                <div class="modal fade" id="modalEditar{{ $value->id }}" tabindex="-1" aria-labelledby="modalEditarLabel{{ $value->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <form action="{{ route('autor.update', $value->id) }}" method="POST" class="modal-content" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="modalEditarLabel{{ $value->id }}">Editar autor</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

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
                                                            <option value="nenhum" {{ $value->conflito == 'nenhum' ? 'selected' : '' }}>nenhum</option>
                                                            <option value="sim" {{ $value->conflito == 'sim' ? 'selected' : '' }}>sim</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">Activo</label>
                                                        <select name="ativo" class="form-select">
                                                            <option value="0" {{ $value->ativo == '0' ? 'selected' : '' }}>Não</option>
                                                            <option value="1" {{ $value->ativo == '1' ? 'selected' : '' }}>sim</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">Alterar Foto de Perfil</label>
                                                        <input type="file" class="form-control" name="foto_perfil" accept="image/*">
                                                    </div>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="submit" class="btn text-white" style="background: #011835">Salvar alterações</button>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Modal Deletar -->
                                <div class="modal fade" id="modalDeletar{{ $value->id }}" tabindex="-1" aria-labelledby="modalDeletarLabel{{ $value->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('autor.destroy', $value->id) }}" method="POST" class="modal-content">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-content">
                                                <div class="modal-header bg-danger">
                                                    <h5 class="modal-title" id="modalDeletarLabel{{ $value->id }}">Confirmar Exclusão</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    Tem certeza que deseja excluir o autor <strong>{{ $value->nome }}</strong>?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-danger">Sim, excluir</button>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                </div>
                                            </div>
                                        </form>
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