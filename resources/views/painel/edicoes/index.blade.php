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
                        <h2 class="page-title">Edições</h2>
                        <p class="page-subtitle">Configure as informações das edições da revista</p>
                    </div>
                    @auth
                        @if (Auth::user()->tipo === 'editor_chefe')
                            <a href="{{ route('edicoes.create') }}" class="btn-custom">
                                <i class="bi bi-plus-circle"></i> Nova edição
                            </a>
                        @endif
                    @endauth
                </div>

                <div class="table-responsive">
                <table id="tabelaEdicoes" class="js-datatable table align-middle table-striped table-hover w-100">
                    <thead class="table-light">
                        <tr>
                            <th data-priority="3">Capa</th>
                            <th data-priority="1">Volume</th>
                            <th data-priority="3">Vol. Nº</th>
                            <th data-priority="2">Número</th>
                            <th data-priority="1">Acções</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($edicoes as $key => $value)
                            <tr>
                                <td>
                                    <img src="{{ asset('storage/' . $value->banner_edicao) }}" alt="Capa" class="rounded" width="36" height="36" style="object-fit:cover;">
                                </td>
                                <td>{{ $value->volume }}</td>
                                <td>{{ $value->volume_numero }}</td>
                                <td>{{ $value->numero }}</td>
                                <td class="d-flex flex-wrap gap-2">
                                    @auth
                                        @if (Auth::user()->tipo === 'editor_chefe')
                                            <a href="{{ route('edicoes.show', $value->id) }}" class="btn btn-sm btn-outline-secondary" title="Ver edição">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditar{{ $value->id }}" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalDeletar{{ $value->id }}" title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        @endif
                                    @endauth
                                </td>
                            </tr>

                            <!-- Modal Editar -->
                            <div class="modal fade" id="modalEditar{{ $value->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header card-header-dark">
                                            <h5 class="modal-title">Editar edição</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('edicoes.update', $value->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body row g-3">
                                                <input type="hidden" name="revista_id" value="{{ $value->revista_id }}">

                                                <div class="col-md-6">
                                                    <label class="form-label">Volume</label>
                                                    <input type="text" name="volume" class="form-control" value="{{ old('volume', $value->volume) }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Número do Volume</label>
                                                    <input type="text" name="volume_numero" class="form-control" value="{{ old('volume_numero', $value->volume_numero ?? '') }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Número da Edição</label>
                                                    <input type="text" name="numero" class="form-control" value="{{ old('numero', $value->numero) }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Ano</label>
                                                    <input type="number" name="ano" class="form-control" value="{{ old('ano', $value->ano) }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Mês</label>
                                                    <select class="form-select" name="mes" required>
                                                        <option value="" disabled>Selecione o mês</option>
                                                        @foreach (['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'] as $mes)
                                                            <option value="{{ $mes }}" {{ old('mes', $value->mes) == $mes ? 'selected' : '' }}>{{ $mes }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Data de Publicação</label>
                                                    <input type="date" name="data_publicacao" class="form-control" value="{{ old('data_publicacao', $value->data_publicacao) }}" required>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label">Destaque da Edição</label>
                                                    <textarea name="destaque" class="form-control" rows="3" required>{{ old('destaque', $value->destaque) }}</textarea>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label">Banner da Edição</label>
                                                    <input type="file" class="form-control" name="banner_edicao">
                                                    @if($value->banner_edicao)
                                                        <small class="text-muted">Atual: {{ $value->banner_edicao }}</small>
                                                    @endif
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
                                            <h5 class="modal-title">Confirmar exclusão</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Tem certeza que deseja excluir a edição <strong>{{ $value->volume }} nº {{ $value->numero }}</strong>?</p>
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
