@extends('layouts.app_admin')
@section('admin_revisores')

    @include('components.sidebar')

    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <div class="main-content">
        @include('components.topbar_app')

        <main class="content-area">
            @include('components.alert')

            <div class="container">
                <div class="page-header-row">
                    <div>
                        <h2 class="page-title">Avaliação do artigo</h2>
                        <p class="page-subtitle">Formulário de avaliação científica</p>
                    </div>
                    <a href="{{ route('artigos.show', $artigo->id) }}" class="btn-custom">
                        <i class="bi bi-arrow-left me-1"></i> Voltar ao artigo
                    </a>
                </div>

                <div class="row g-4">
                    {{-- Detalhes do artigo --}}
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header card-header-dark">
                                <h5 class="mb-0">
                                    <i class="bi bi-file-earmark-text me-2"></i>Detalhes do artigo
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <p class="mb-1 text-muted small">Título</p>
                                    <p class="mb-0 fw-semibold">{{ $artigo->titulo }}</p>
                                </div>
                                <div class="mb-3">
                                    <p class="mb-1 text-muted small">Autor</p>
                                    <p class="mb-0">{{ $artigo->autor_nome }}</p>
                                </div>
                                <div class="mb-3">
                                    <p class="mb-1 text-muted small">Data de submissão</p>
                                    <p class="mb-0">{{ $artigo->data_submissao ? \Carbon\Carbon::parse($artigo->data_submissao)->format('d/m/Y') : '—' }}</p>
                                </div>
                                <div>
                                    <p class="mb-1 text-muted small">Resumo</p>
                                    <p class="mb-0" style="font-size:.9rem;line-height:1.6;">{{ $artigo->resumo }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Formulário de avaliação --}}
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0">
                            <div class="card-header card-header-dark">
                                <h5 class="mb-0">
                                    <i class="bi bi-check2-circle me-2"></i>Avaliação do editor
                                </h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('avaliacoes.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="artigo_id"      value="{{ $artigo->id }}">
                                    <input type="hidden" name="revisor_id"     value="{{ auth()->id() }}">
                                    <input type="hidden" name="data_avaliacao" value="{{ now()->format('Y-m-d') }}">
                                    <input type="hidden" name="status"         value="revisao">

                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label for="nota_final" class="form-label fw-semibold">Nota final <span class="text-muted fw-normal">(0 – 10)</span></label>
                                            <input type="number" class="form-control @error('nota_final') is-invalid @enderror"
                                                   id="nota_final" name="nota_final" min="0" max="10"
                                                   value="{{ old('nota_final') }}" required>
                                            @error('nota_final') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>

                                        <div class="col-sm-4">
                                            <label for="criterio_originalidade" class="form-label fw-semibold">Originalidade <span class="text-muted fw-normal">(1–5)</span></label>
                                            <input type="number" class="form-control @error('criterio_originalidade') is-invalid @enderror"
                                                   id="criterio_originalidade" name="criterio_originalidade" min="1" max="5"
                                                   value="{{ old('criterio_originalidade') }}" required>
                                            @error('criterio_originalidade') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>

                                        <div class="col-sm-4">
                                            <label for="criterio_relevancia" class="form-label fw-semibold">Relevância <span class="text-muted fw-normal">(1–5)</span></label>
                                            <input type="number" class="form-control @error('criterio_relevancia') is-invalid @enderror"
                                                   id="criterio_relevancia" name="criterio_relevancia" min="1" max="5"
                                                   value="{{ old('criterio_relevancia') }}" required>
                                            @error('criterio_relevancia') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>

                                        <div class="col-sm-4">
                                            <label for="criterio_clareza" class="form-label fw-semibold">Clareza <span class="text-muted fw-normal">(1–5)</span></label>
                                            <input type="number" class="form-control @error('criterio_clareza') is-invalid @enderror"
                                                   id="criterio_clareza" name="criterio_clareza" min="1" max="5"
                                                   value="{{ old('criterio_clareza') }}" required>
                                            @error('criterio_clareza') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>

                                        <div class="col-12">
                                            <label for="veredito_revisor" class="form-label fw-semibold">Decisão</label>
                                            <select class="form-select @error('veredito_revisor') is-invalid @enderror"
                                                    id="veredito_revisor" name="veredito_revisor" required>
                                                <option value="">— Selecione —</option>
                                                <option value="aprovado"  {{ old('veredito_revisor') === 'aprovado'  ? 'selected' : '' }}>Aprovar</option>
                                                <option value="revisão"   {{ old('veredito_revisor') === 'revisão'   ? 'selected' : '' }}>Solicitar revisão</option>
                                                <option value="rejeitado" {{ old('veredito_revisor') === 'rejeitado' ? 'selected' : '' }}>Rejeitar</option>
                                            </select>
                                            @error('veredito_revisor') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>

                                        <div class="col-12">
                                            <label for="comentarios" class="form-label fw-semibold">Comentário</label>
                                            <textarea class="form-control @error('comentarios') is-invalid @enderror"
                                                      id="comentarios" name="comentarios"
                                                      rows="5" required>{{ old('comentarios') }}</textarea>
                                            @error('comentarios') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>

                                        <div class="col-12">
                                            <button type="submit" class="btn-custom w-100">
                                                <i class="bi bi-send me-1"></i> Enviar avaliação
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

@endsection
