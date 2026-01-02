@extends('layouts.app_admin')
@section('admin_edicoes')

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
                                <h2 class="page-title">Todos os utilizadores</h2>
                                <p class="page-subtitle">Gerencie os utilizadores da revista aqui...</p>
                            </div>
                            @auth
                                @if (Auth::user()->tipo === 'editor_chefe')
                                    <a href="{{route('painel.usuario.create')}}" class="btn-custom"><i class="bi bi-plus-circle"></i>Novo usuário</a>
                                @endif
                            @endauth
                        </div>
                    </div>
            
                    <div class="table-responsive">
                        <table id="tabelaUsuario" class="table table-bordered align-middle table-bordered table-striped table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Nome</th>
                                    <th>Tipo</th>
                                    <th>Status</th>
                                    <th>Acções</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($usuarios as $key => $value)
                                    <tr>
                                        <td>{{ $value->name }}</td>
                                        <td>{{ $value->tipo }}</td>
                                        <td>
                                            @if ($value->ativo)
                                                <span class="badge bg-success status-badge">Activo</span>
                                            @else
                                                <span class="badge bg-warning status-badge">Inativo</span>
                                            @endif
                                        </td>
                                        <td>
                                        @auth
                                            @if (Auth::user()->tipo === 'editor_chefe')
                                                    <!-- Botões -->
                                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditar{{ $value->id }}">
                                                        <i class="bi bi-pencil "></i>
                                                    </button>
    
                                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalDeletar{{ $value->id }}">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
    
                                                    <a href="{{ route('usuario.show', $value->id) }}"
                                                        class="btn btn-sm btn-outline-secondary">
                                                            <i class="bi bi-eye"></i>
                                                    </a>
                                                @endif
                                            @endauth
                                        </td>
                                    </tr>
    
                                    <!-- Modal Editar -->
                                    <div class="modal fade" id="modalEditar{{ $value->id }}" tabindex="-1" aria-labelledby="modalEditarLabel{{ $value->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <form action="{{ route('usuario.update', $value->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="modalEditarLabel{{ $value->id }}">Editar usuário</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                                    </div>
    
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label for="name" class="form-label">Nome</label>
                                                            <input type="text" class="form-control" id="name" name="name" required value="{{$value->name}}">
                                                            @error('name')
                                                                <span class="text-danger">{{$message}}</span>
                                                            @enderror
                                                        </div>
                                
                                                        <div class="mb-3">
                                                            <label for="email" class="form-label">Email</label>
                                                            <input type="text" class="form-control" id="email" name="email" required value="{{$value->email}}">
                                                            @error('email')
                                                                <span class="text-danger">{{$message}}</span>
                                                            @enderror
                                                        </div>
                                                    
                                                        <div class="mb-3">
                                                            <label for="tipo" class="form-label">Tipo *</label>
                                                            <select id="tipo" name="tipo" class="form-select" required>
                                                                <option value="">-- Selecione --</option>
                                                                <option value="autor" {{ $value->tipo == 'autor' ? 'selected' : '' }}>autor</option>
                                                                <option value="revisor" {{ $value->tipo == 'revisor' ? 'selected' : '' }}>revisor</option>
                                                                <option value="editor" {{ $value->tipo == 'editor' ? 'selected' : '' }}>editor</option>
                                                                <option value="revisor_externo" {{$value->tipo == 'revisor_externo' ? 'selected' : ''}}>Revisor Externo</option>
                                                                <option value="editor_chefe" {{ $value->tipo == 'editor_chefe' ? 'selected' : '' }}>editor chefe</option>
                                                                <option value="equipa_tecnica" {{ $value->tipo == 'equipa_tecnica' ? 'selected' : '' }}>equipa tecnica</option>
                                                                <option value="admin" {{ $value->tipo == 'admin' ? 'selected' : '' }}>admin</option>
                                                            </select>
                                                            @error('tipo')
                                                                <span class="text-danger">{{$message}}</span>
                                                            @enderror
                                                        </div>
    
                                                        <div class="mb-3">
                                                            <label for="convidado" class="form-label">Convidado *</label>
                                                            <select id="convidado" name="convidado" class="form-select" value="{{ old('convidado') }}" required>
                                                                <option value="">-- Selecione --</option>
                                                                <option value="1" {{ $value->convidado == 1 ? 'selected' : '' }}>Sim</option>
                                                                <option value="0" {{ $value->convidado == 0 ? 'selected' : '' }}>Não</option>
                                                            </select>
                                                            @error('convidado')
                                                                <span class="text-danger">{{$message}}</span>
                                                            @enderror
                                                        </div>
                                                    
                                                        <div class="mb-3">
                                                            <label for="ativo" class="form-label">Ativo *</label>
                                                            <select id="ativo" name="ativo" class="form-select" required>
                                                                <option value="">-- Selecione --</option>
                                                                <option value="1" {{ $value->ativo == 1 ? 'selected' : '' }}>Ativo</option>
                                                                <option value="0" {{ $value->ativo == 0 ? 'selected' : '' }}>Inativo</option>
                                                            </select>
                                                        </div>
    
                                                        <div class="mb-3">
                                                            <label for="especialidade" class="form-label">Especialidade</label>
                                                            <input type="text" class="form-control" id="especialidade" name="especialidade" required value="{{$value->especialidade}}">
                                                            @error('especialidade')
                                                                <span class="text-danger">{{$message}}</span>
                                                            @enderror
                                                        </div>
    
                                                        <div class="mb-3">
                                                            <label for="senha" class="form-label">Nova senha (opcional)</label>
                                                            <input type="password" name="password" id="senha" class="form-control">
                                                            @error('password')
                                                                <span class="text-danger">{{ $message }}</span>
                                                            @enderror
                                                            <div class="form-text">Deixe em branco se não quiser alterar a senha.</div>
                                                        </div>
    
                                                    </div>
    
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn text-white" style="background-color: #011835">Salvar</button>
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                    </div>

                                        </div>                                                </div>
                                            </form>
                                    </div>
    
                                    <!-- Modal Deletar -->
                                    <div class="modal fade" id="modalDeletar{{ $value->id }}" tabindex="-1" aria-labelledby="deletarLabel{{ $value->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header bg-danger">
                                                    <h5 class="modal-title" id="deletarLabel{{ $value->id }}">Confirmar Exclusão</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Tem certeza que deseja excluir o usuario <strong>{{ $value->name }}?</p>
                                                </div>
                                                <form action="{{ route('usuario.destroy', $value->id) }}" method="POST">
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