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
                <div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="page-title">Edições</h2>
                            <p class="page-subtitle">Configure as informações da edição</p>
                        </div>
                        @auth
                            @if (Auth::user()->tipo === 'editor_chefe')
                                <a href="{{route('edicoes.create')}}" class="btn-custom"><i class="bi bi-plus-circle"></i> Novo volume</a>
                            @endif
                        @endauth
                    </div>
                </div>
        
                <div class="table-responsive">
                    <table id="tabelaEdicoes" class="table table-bordered align-middle table-bordered table-striped table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Img</th>
                                <th>Volume</th>
                                <th>Volume numero</th>
                                <th>Numero</th>
                                <th>Acções</th>
                            </tr>
                        </thead>

                            @foreach ($edicoes as $key => $value)
                                <tr>
                                    <td><img src="{{ asset('storage/' .$value->banner_edicao)}}" alt="" width="30px"></td>
                                    <td>{{ $value->volume }}</td>
                                    <td>{{ $value->volume_numero }}</td>
                                    <td>{{ $value->numero }}</td>
                                    <td>

                                    @auth
                                        @if (Auth::user()->tipo === 'editor_chefe')
                                            <!-- Botões -->
                                            <a href="{{ route('edicoes.show', $value->id) }}" class="btn btn-sm btn-outline-success">Ver edição</a>
                                        @endif
                                    @endauth

                                    @auth
                                        @if (Auth::user()->tipo === 'editor_chefe')
                                            <!-- Botões -->
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditar{{ $value->id }}">
                                                Editar
                                            </button>
                                        @endif
                                    @endauth

                                    @auth
                                        @if (Auth::user()->tipo === 'editor_chefe')
                                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalDeletar{{ $value->id }}">
                                                Deletar
                                            </button>
                                        @endif
                                    @endauth
                                    </td>
                                </tr>

                                <!-- Modal Editar -->
                                <div class="modal fade" id="modalEditar{{ $value->id }}" tabindex="-1" aria-labelledby="editarLabel{{ $value->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title text-white" id="editarLabel{{ $value->id }}">Editar edição</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>

                                            <form action="{{ route('edicoes.update', $value->id) }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <input type="hidden" name="revista_id" value="{{ $value->revista_id }}">
                                            
                                                    <div class="mb-3">
                                                        <label class="form-label">Volume</label>
                                                        <input type="text" name="volume" class="form-control" 
                                                                value="{{ old('volume', $value->volume) }}" required>
                                                    </div>
                                            
                                                    <div class="mb-3">
                                                        <label class="form-label">Número do Volume</label>
                                                        <input type="text" name="volume_numero" class="form-control" 
                                                                value="{{ old('volume_numero', $value->volume_numero ?? '') }}">
                                                    </div>
                                            
                                                    <div class="mb-3">
                                                        <label class="form-label">Número da Edição</label>
                                                        <input type="text" name="numero" class="form-control" 
                                                                value="{{ old('numero', $value->numero) }}" required>
                                                    </div>
                                            
                                                    <div class="mb-3">
                                                        <label class="form-label">Ano</label>
                                                        <input type="number" name="ano" class="form-control" 
                                                                value="{{ old('ano', $value->ano) }}" required>
                                                    </div>
                                            
                                                    <div class="mb-3">
                                                        <label for="mes" class="form-label">Mês</label>
                                                        <select class="form-select" id="mes" name="mes" required>
                                                            <option value="" disabled>Selecione o mês</option>
                                                            @foreach ([
                                                                'Janeiro','Fevereiro','Março','Abril','Maio','Junho',
                                                                'Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'
                                                            ] as $mes)
                                                                <option value="{{ $mes }}" 
                                                                    {{ old('mes', $value->mes) == $mes ? 'selected' : '' }}>
                                                                    {{ $mes }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                            
                                                    <div class="mb-3">
                                                        <label for="destaque" class="form-label">Destaque da Edição</label>
                                                        <textarea name="destaque" id="destaque" class="form-control" required>{{ old('destaque', $value->destaque) }}</textarea>
                                                    </div>
                                            
                                                    <div class="mb-3">
                                                        <label class="form-label">Data de Publicação</label>
                                                        <input type="date" name="data_publicacao" class="form-control" 
                                                                value="{{ old('data_publicacao', $value->data_publicacao) }}" required>
                                                    </div>
                                            
                                                    <div class="mb-3">
                                                        <label for="banner_edicao" class="form-label">Banner da Edição</label>
                                                        <input type="file" class="form-control" name="banner_edicao">
                                                        @if($value->banner_edicao)
                                                            <small class="text-muted">Atual: {{ $value->banner_edicao }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                    <button type="submit" class="btn text-white" style="background-color: #011835">Salvar alterações</button>
                                                </div>
                                            </form>                                            
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Deletar -->
                                <div class="modal fade" id="modalDeletar{{ $value->id }}" tabindex="-1" aria-labelledby="deletarLabel{{ $value->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content text-white">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="deletarLabel{{ $value->id }}">Confirmar exclusão</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Tem certeza que deseja excluir a edição <strong>{{ $value->volume }} {{ $value->numero }}</strong>?</p>
                                            </div>
                                            <form action="{{ route('edicoes.destroy', $value->id) }}" method="POST">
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