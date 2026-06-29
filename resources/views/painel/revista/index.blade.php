@extends('layouts.app_admin')
@section('configuracao')

    @include('components.sidebar')
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <div class="main-content">
        @include('components.topbar_app')

        <main class="content-area">
            @include('components.alert')

            <div class="container">

                <div class="page-header-row">
                    <div>
                        <h2 class="page-title">Configuração da revista</h2>
                        <p class="page-subtitle">Gerencie as informações e definições da revista</p>
                    </div>
                    @if($revista)
                        @auth
                            @if(Auth::user()->tipo === 'editor_chefe')
                                <button class="btn-custom" data-bs-toggle="modal" data-bs-target="#modalEditarRevista">
                                    <i class="bi bi-pencil-square"></i> Editar configuração
                                </button>
                            @endif
                        @endauth
                    @endif
                </div>

                @if($revista)

                    {{-- Dados da revista --}}
                    <div class="row g-4">

                        <div class="col-lg-8">
                            <div class="card shadow-sm border-0">
                                <div class="card-header card-header-dark">
                                    <h5 class="mb-0">
                                        <i class="bi bi-journal-richtext me-2"></i>Identificação
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-8">
                                            <p class="mb-1 text-muted small">Nome da revista</p>
                                            <p class="mb-0 fw-semibold fs-5" style="color:#011835;">{{ $revista->nome }}</p>
                                        </div>
                                        <div class="col-md-4">
                                            <p class="mb-1 text-muted small">ISSN</p>
                                            <p class="mb-0 fw-semibold">
                                                @if($revista->issn)
                                                    {{ $revista->issn }}
                                                @else
                                                    <span class="text-muted">Não definido</span>
                                                @endif
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-1 text-muted small">Área de conhecimento</p>
                                            <p class="mb-0 fw-semibold">{{ $revista->area }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-1 text-muted small">Periodicidade</p>
                                            <p class="mb-0 fw-semibold">{{ $revista->periodicidade }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-1 text-muted small">País</p>
                                            <p class="mb-0 fw-semibold">{{ $revista->pais }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-1 text-muted small">E-mail de contacto</p>
                                            <p class="mb-0 fw-semibold">
                                                <a href="mailto:{{ $revista->email_contato }}"
                                                   style="color:#011835;text-decoration:none;">
                                                    {{ $revista->email_contato }}
                                                </a>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="card shadow-sm border-0 h-100">
                                <div class="card-header card-header-dark">
                                    <h5 class="mb-0">
                                        <i class="bi bi-info-circle me-2"></i>Estado
                                    </h5>
                                </div>
                                <div class="card-body d-flex flex-column gap-3">
                                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                        <span class="text-muted small">Estado</span>
                                        <span class="badge bg-success">Activa</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                        <span class="text-muted small">Configurada em</span>
                                        <span class="small fw-semibold">{{ $revista->created_at->format('d/m/Y') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center py-2">
                                        <span class="text-muted small">Última actualização</span>
                                        <span class="small fw-semibold">{{ $revista->updated_at->format('d/m/Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                @else

                    {{-- Empty state com formulário de criação --}}
                    <div class="card shadow-sm border-0">
                        <div class="card-header card-header-dark">
                            <h5 class="mb-0">
                                <i class="bi bi-journal-plus me-2"></i>Configurar a revista
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="alert-norma mb-4" style="background:#fff8ee;border:1px solid #ffbb70;border-radius:8px;padding:14px 18px;display:flex;gap:10px;color:#344054;font-size:.9rem;">
                                <i class="bi bi-info-circle-fill" style="color:#ffbb70;flex-shrink:0;margin-top:2px;"></i>
                                <div>A revista ainda não foi configurada. Preencha os campos abaixo para dar início ao sistema editorial.</div>
                            </div>

                            <form action="{{ route('revista.store') }}" method="POST">
                                @csrf
                                <div class="row g-3">

                                    <div class="col-md-8">
                                        <label class="form-label fw-semibold">Nome da revista <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('nome') is-invalid @enderror"
                                               name="nome" value="{{ old('nome') }}" required
                                               placeholder="Ex: Vanguarda Académica">
                                        @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">ISSN <span class="text-muted fw-normal">(opcional)</span></label>
                                        <input type="text" class="form-control @error('issn') is-invalid @enderror"
                                               name="issn" value="{{ old('issn') }}"
                                               placeholder="XXXX-XXXX">
                                        @error('issn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Área de conhecimento <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('area') is-invalid @enderror"
                                               name="area" value="{{ old('area') }}" required
                                               placeholder="Ex: Multidisciplinar">
                                        @error('area') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Periodicidade <span class="text-danger">*</span></label>
                                        <select class="form-select @error('periodicidade') is-invalid @enderror"
                                                name="periodicidade" required>
                                            <option value="">— Selecione —</option>
                                            @foreach(['Semestral','Trimestral','Quadrimestral','Bimensal','Mensal','Anual'] as $p)
                                                <option value="{{ $p }}" {{ old('periodicidade') == $p ? 'selected' : '' }}>{{ $p }}</option>
                                            @endforeach
                                        </select>
                                        @error('periodicidade') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">País <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('pais') is-invalid @enderror"
                                               name="pais" value="{{ old('pais') }}" required
                                               placeholder="Ex: Angola">
                                        @error('pais') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">E-mail de contacto <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control @error('email_contato') is-invalid @enderror"
                                               name="email_contato" value="{{ old('email_contato') }}" required
                                               placeholder="revista@exemplo.com">
                                        @error('email_contato') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-12 mt-2">
                                        <button type="submit" class="btn-custom">
                                            <i class="bi bi-floppy me-1"></i> Guardar configuração
                                        </button>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>

                @endif

            </div>
        </main>
    </div>

{{-- Modal de edição (só renderiza se a revista já existe) --}}
@if($revista)
<div class="modal fade" id="modalEditarRevista" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header card-header-dark">
                <h5 class="modal-title">
                    <i class="bi bi-pencil-square me-2"></i>Editar configuração da revista
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('revista.store') }}" method="POST">
                @csrf
                <div class="modal-body row g-3">

                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Nome da revista <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nome') is-invalid @enderror"
                               name="nome" value="{{ old('nome', $revista->nome) }}" required>
                        @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ISSN <span class="text-muted fw-normal">(opcional)</span></label>
                        <input type="text" class="form-control @error('issn') is-invalid @enderror"
                               name="issn" value="{{ old('issn', $revista->issn) }}"
                               placeholder="XXXX-XXXX">
                        @error('issn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Área de conhecimento <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('area') is-invalid @enderror"
                               name="area" value="{{ old('area', $revista->area) }}" required>
                        @error('area') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Periodicidade <span class="text-danger">*</span></label>
                        <select class="form-select @error('periodicidade') is-invalid @enderror"
                                name="periodicidade" required>
                            @foreach(['Semestral','Trimestral','Quadrimestral','Bimensal','Mensal','Anual'] as $p)
                                <option value="{{ $p }}"
                                    {{ old('periodicidade', $revista->periodicidade) == $p ? 'selected' : '' }}>
                                    {{ $p }}
                                </option>
                            @endforeach
                        </select>
                        @error('periodicidade') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">País <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('pais') is-invalid @enderror"
                               name="pais" value="{{ old('pais', $revista->pais) }}" required>
                        @error('pais') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">E-mail de contacto <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email_contato') is-invalid @enderror"
                               name="email_contato" value="{{ old('email_contato', $revista->email_contato) }}" required>
                        @error('email_contato') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn-custom btn-sm">
                        <i class="bi bi-floppy me-1"></i> Guardar alterações
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Reabrir modal se houver erros de validação --}}
@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new bootstrap.Modal(document.getElementById('modalEditarRevista')).show();
    });
</script>
@endif

@endif

@endsection
