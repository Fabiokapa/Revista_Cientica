@extends('layouts.app_admin')
@section('admin_revisores')
    <main>
        <section>
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-4">
                     <h2 class="mb-4" style="color: #011835;">Todos os revisores</h2>
                     @auth
                        @if (Auth::user()->tipo === 'editor_chefe')
                            <a href="{{route('revisores.create')}}" class="btn" style="border-color:#011835; color:#011835;">Novo revisor</a>
                        @endif
                     @endauth
                </div>
        
                <div class="table-responsive">
                    <table id="tabelaRevisor" class="table table-bordered align-middle">
                        <thead class="table-light">
                        <tr>
                            <th>Nome</th>
                            <th>email</th>
                            <th>Espacialidade</th>
                            <th>Data criação</th>
                            <th>Acções</th>
                        </tr>
                        </thead>
                        
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
        
                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <tbody>
                            @foreach ($revisores as $key => $value)
                                <tr>
                                    <td>{{ $value->name }}</td>
                                    <td>{{ $value->email }}</td>
                                    <td>{{ $value->especialidade }}</td>
                                    <td>{{ $value->created_at }}</td>
                                    <td>
                                        <!-- Botões -->
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditar{{ $value->id }}">
                                            Editar
                                        </button>

                                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalDeletar{{ $value->id }}">
                                            Deletar
                                        </button>
                                    </td>
                                </tr>

                                <!-- Modal Editar -->
                                <div class="modal fade" id="modalEditar{{ $value->id }}" tabindex="-1" aria-labelledby="modalEditarLabel{{ $value->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title text-white" id="modalEditarLabel{{ $value->id }}">Editar Revisor</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                            </div>

                                            <form action="{{ route('revisores.update', $value->id) }}" method="POST" class="modal-content">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label>Nome</label>
                                                        <input type="text" name="nome" class="form-control" value="{{ $value->nome }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Email</label>
                                                        <input type="email" name="email" class="form-control" value="{{ $value->email }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Especialidade</label>
                                                        <input type="text" name="especialidade" class="form-control" value="{{ $value->especialidade }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Afiliação</label>
                                                        <input type="text" name="afiliacao" class="form-control" value="{{ $value->afiliacao }}">
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Deletar -->
                                <div class="modal fade" id="modalDeletar{{ $value->id }}" tabindex="-1" aria-labelledby="modalDeletarLabel{{ $value->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger">
                                                <h5 class="modal-title" id="modalDeletarLabel{{ $value->id }}">Confirmar Exclusão</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Tem certeza que deseja deletar o revisor <strong>{{ $value->nome }}</strong>?</p>
                                            </div>
                                            <form action="{{ route('revisores.destroy', $value->id) }}" method="POST" class="modal-content">
                                                @csrf
                                                @method('DELETE')
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-danger">Sim, deletar</button>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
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
        </section>
    </main>
@endsection