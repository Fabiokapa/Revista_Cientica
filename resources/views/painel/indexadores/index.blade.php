@extends('layouts.app_admin')
@section('indexadores')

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
                            <h2 class="page-title">Todos os indexadores</h2>
                            <p class="page-subtitle">Gerencie os indexadores da revista aqui...</p>
                        </div>
                        @auth
                            @if (Auth::user()->tipo === 'editor_chefe')
                                <a href="{{route('painel.indexadores.create')}}" class="btn-custom"><i class="bi bi-plus-circle"></i> Novo indexador</a>
                            @endif
                        @endauth
                    </div>
                </div>
            
                <div class="table-responsive">
                    <table id="tabelaAutores" class="table table-bordered align-middle table-bordered table-striped table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Nome</th>
                                <th>Acções</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($indexadores as $key => $value)
                                <tr>
                                    <td>{{ $value->nome }}</td>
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
                                        <form action="{{ route('indexadores.update', $value->id) }}" method="POST" class="modal-content" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="modalEditarLabel{{ $value->id }}">Editar indexador</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Nome</label>
                                                        <input type="text" name="nome" class="form-control" value="{{ $value->nome }}">
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">Logo (Deixa em branco caso não deseje alterar)</label>
                                                        <input type="file" name="logo" class="form-control" value="{{ $value->logo }}">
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
                                        <form action="{{ route('indexadores.destroy', $value->id) }}" method="POST" class="modal-content">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-content">
                                                <div class="modal-header bg-danger">
                                                    <h5 class="modal-title" id="modalDeletarLabel{{ $value->id }}">Confirmar Exclusão</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    Tem certeza que deseja excluir o indexador <strong>{{ $value->nome }}</strong>?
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