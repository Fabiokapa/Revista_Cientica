@extends('layouts.app_admin')
@section('admin_edicoes')

    @include('components.sidebar')
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <div class="main-content">
        @include('components.topbar_app')

        <main class="content-area">
            @include('components.alert')
            <div class="container">

                <div class="page-header-row">
                    <div>
                        <h2 class="page-title">Utilizadores</h2>
                        <p class="page-subtitle">Gerencie os utilizadores da revista</p>
                    </div>
                    @auth
                        @if (Auth::user()->tipo === 'editor_chefe')
                            <a href="{{ route('painel.usuario.create') }}" class="btn-custom">
                                <i class="bi bi-plus-circle"></i> Novo utilizador
                            </a>
                        @endif
                    @endauth
                </div>

                <div class="table-responsive">
                <table id="tabelaUsuario" class="js-datatable table align-middle table-striped table-hover w-100">
                    <thead class="table-light">
                        <tr>
                            <th data-priority="1">Nome</th>
                            <th data-priority="3">Tipo</th>
                            <th data-priority="2">Status</th>
                            <th data-priority="1">Acções</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($usuarios as $value)
                            @php $isEditando = session('open_modal_id') == $value->id; @endphp
                            <tr>
                                <td>{{ $value->name }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ ucfirst(str_replace('_', ' ', $value->tipo)) }}
                                    </span>
                                </td>
                                <td>
                                    @if ($value->ativo)
                                        <span class="badge bg-success status-badge">Activo</span>
                                    @else
                                        <span class="badge bg-warning text-dark status-badge">Inactivo</span>
                                    @endif
                                </td>
                                <td>
                                    @auth
                                        @if (Auth::user()->tipo === 'editor_chefe')
                                            <div class="d-flex gap-2">
                                                <button class="btn btn-sm btn-outline-primary"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalEditar{{ $value->id }}"
                                                        title="Editar">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalDeletar{{ $value->id }}"
                                                        title="Eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                                <a href="{{ route('painel.usuario.show', $value->id) }}"
                                                   class="btn btn-sm btn-outline-secondary"
                                                   title="Ver detalhes">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </div>
                                        @endif
                                    @endauth
                                </td>
                            </tr>

                            <!-- Modal Editar -->
                            <div class="modal fade" id="modalEditar{{ $value->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header card-header-dark">
                                            <h5 class="modal-title">
                                                <i class="bi bi-person-gear me-2"></i>Editar utilizador
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('usuario.update', $value->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body row g-3">

                                                @if($isEditando && $errors->any())
                                                    <div class="col-12">
                                                        <div class="alert alert-danger py-2 mb-0">
                                                            <i class="bi bi-exclamation-triangle me-1"></i>
                                                            Corrija os erros assinalados antes de guardar.
                                                        </div>
                                                    </div>
                                                @endif

                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Nome</label>
                                                    <input type="text"
                                                           class="form-control {{ $isEditando && $errors->has('name') ? 'is-invalid' : '' }}"
                                                           name="name" required
                                                           value="{{ $isEditando ? old('name', $value->name) : $value->name }}">
                                                    @if($isEditando && $errors->has('name'))
                                                        <div class="invalid-feedback">{{ $errors->first('name') }}</div>
                                                    @endif
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Email</label>
                                                    <input type="email"
                                                           class="form-control {{ $isEditando && $errors->has('email') ? 'is-invalid' : '' }}"
                                                           name="email" required
                                                           value="{{ $isEditando ? old('email', $value->email) : $value->email }}">
                                                    @if($isEditando && $errors->has('email'))
                                                        <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                                                    @endif
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Tipo</label>
                                                    <select name="tipo"
                                                            class="form-select {{ $isEditando && $errors->has('tipo') ? 'is-invalid' : '' }}"
                                                            required>
                                                        <option value="">— Selecione —</option>
                                                        @foreach (['revisor','revisor_externo','editor','editor_chefe','equipa_tecnica','admin'] as $tipo)
                                                            @php $tipoVal = $isEditando ? old('tipo', $value->tipo) : $value->tipo; @endphp
                                                            <option value="{{ $tipo }}" {{ $tipoVal == $tipo ? 'selected' : '' }}>
                                                                {{ ucfirst(str_replace('_', ' ', $tipo)) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @if($isEditando && $errors->has('tipo'))
                                                        <div class="invalid-feedback">{{ $errors->first('tipo') }}</div>
                                                    @endif
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Estado</label>
                                                    <select name="ativo"
                                                            class="form-select {{ $isEditando && $errors->has('ativo') ? 'is-invalid' : '' }}"
                                                            required>
                                                        <option value="">— Selecione —</option>
                                                        @php $ativoVal = $isEditando ? old('ativo', $value->ativo) : $value->ativo; @endphp
                                                        <option value="1" {{ $ativoVal == 1 ? 'selected' : '' }}>Activo</option>
                                                        <option value="0" {{ $ativoVal == 0 && $ativoVal !== '' ? 'selected' : '' }}>Inactivo</option>
                                                    </select>
                                                    @if($isEditando && $errors->has('ativo'))
                                                        <div class="invalid-feedback">{{ $errors->first('ativo') }}</div>
                                                    @endif
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Especialidade</label>
                                                    <input type="text"
                                                           class="form-control {{ $isEditando && $errors->has('especialidade') ? 'is-invalid' : '' }}"
                                                           name="especialidade"
                                                           value="{{ $isEditando ? old('especialidade', $value->especialidade) : $value->especialidade }}">
                                                    @if($isEditando && $errors->has('especialidade'))
                                                        <div class="invalid-feedback">{{ $errors->first('especialidade') }}</div>
                                                    @endif
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Universidade</label>
                                                    <input type="text"
                                                           class="form-control {{ $isEditando && $errors->has('universidade') ? 'is-invalid' : '' }}"
                                                           name="universidade"
                                                           value="{{ $isEditando ? old('universidade', $value->universidade) : $value->universidade }}">
                                                    @if($isEditando && $errors->has('universidade'))
                                                        <div class="invalid-feedback">{{ $errors->first('universidade') }}</div>
                                                    @endif
                                                </div>

                                                <div class="col-12">
                                                    <label class="form-label fw-semibold">Foto de perfil</label>
                                                    <div class="d-flex align-items-center gap-3 mb-2">
                                                        <img src="{{ $value->foto_url }}"
                                                             alt="Foto de {{ $value->name }}"
                                                             class="rounded-circle border"
                                                             style="width:56px;height:56px;object-fit:cover;">
                                                        <span class="text-muted small">Foto actual</span>
                                                    </div>
                                                    <input type="file"
                                                           class="form-control {{ $isEditando && $errors->has('foto') ? 'is-invalid' : '' }}"
                                                           name="foto"
                                                           accept="image/jpeg,image/png">
                                                    <div class="form-text">JPG ou PNG, máximo 2 MB. Deixe em branco para não alterar.</div>
                                                    @if($isEditando && $errors->has('foto'))
                                                        <div class="invalid-feedback">{{ $errors->first('foto') }}</div>
                                                    @endif
                                                </div>

                                                <div class="col-12">
                                                    <label class="form-label fw-semibold">
                                                        Nova senha <span class="text-muted fw-normal">(opcional)</span>
                                                    </label>
                                                    <input type="password" name="password"
                                                           class="form-control {{ $isEditando && $errors->has('password') ? 'is-invalid' : '' }}">
                                                    @if($isEditando && $errors->has('password'))
                                                        <div class="invalid-feedback">{{ $errors->first('password') }}</div>
                                                    @endif
                                                </div>

                                                <div class="col-12">
                                                    <label class="form-label fw-semibold">Confirmar nova senha</label>
                                                    <input type="password" name="password_confirmation" class="form-control">
                                                    <div class="form-text">Deixe em branco para não alterar a senha.</div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="form-check form-switch mt-1">
                                                        @php
                                                            $ciVal = $isEditando
                                                                ? old('comissao_internacional', $value->comissao_internacional)
                                                                : $value->comissao_internacional;
                                                        @endphp
                                                        <input class="form-check-input" type="checkbox"
                                                               id="comissao_internacional_{{ $value->id }}"
                                                               name="comissao_internacional"
                                                               value="1"
                                                               {{ $ciVal ? 'checked' : '' }}>
                                                        <label class="form-check-label fw-semibold"
                                                               for="comissao_internacional_{{ $value->id }}">
                                                            Membro da Comissão Científica Internacional
                                                        </label>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                <button type="submit" class="btn-custom btn-sm">
                                                    <i class="bi bi-floppy me-1"></i>Guardar alterações
                                                </button>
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
                                            <p>Tem a certeza que deseja eliminar o utilizador <strong>{{ $value->name }}</strong>?</p>
                                            <p class="text-muted small">Esta acção não pode ser desfeita.</p>
                                        </div>
                                        <form action="{{ route('usuario.destroy', $value->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                <button type="submit" class="btn btn-danger">
                                                    <i class="bi bi-trash me-1"></i>Eliminar
                                                </button>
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

@if(session('open_modal_id'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modalEl = document.getElementById('modalEditar{{ session('open_modal_id') }}');
        if (modalEl) {
            new bootstrap.Modal(modalEl).show();
        }
    });
</script>
@endif

@endsection
