@extends('layouts.app_admin')
@section('admin_edicoes')

    @include('components.sidebar')
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <div class="main-content">
        @include('components.topbar_app')
        @include('components.alert')

        <main class="content-area">
            <div class="container">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="page-title mb-0">Avaliação — Revisor Externo</h2>
                    <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Voltar
                    </a>
                </div>

                @php $jaAvaliou = ! is_null($avaliacaoRevisorExterno); @endphp

                @if($jaAvaliou)
                    <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <div>
                            <strong>Avaliação já submetida</strong> em
                            {{ $avaliacaoRevisorExterno->created_at->format('d/m/Y \à\s H:i') }}.
                            Não é possível alterar após a submissão.
                        </div>
                    </div>
                @endif

                <div class="row g-4">

                    <!-- Dados do artigo -->
                    <div class="col-md-6">
                        <div class="card p-4 shadow-sm h-100">
                            <h5 class="mb-3"><i class="bi bi-file-earmark-text me-2"></i>Detalhes do artigo</h5>
                            <p><strong>Título:</strong> {{ $artigo->titulo }}</p>
                            <p><strong>Área:</strong> {{ $artigo->area ?? '—' }}</p>
                            <p><strong>Submissão:</strong> {{ optional($artigo->data_submissao)->format('d/m/Y') ?? '—' }}</p>
                            <p><strong>Resumo:</strong> {{ $artigo->resumo }}</p>
                            <p class="text-muted small mt-3">
                                <i class="bi bi-eye-slash me-1"></i>
                                Avaliação cega — a identidade do autor é ocultada para garantir imparcialidade.
                            </p>
                        </div>
                    </div>

                    <!-- Formulário -->
                    <div class="col-md-6">
                        <div class="card p-4 shadow-sm">
                            <h5 class="mb-3"><i class="bi bi-clipboard-check me-2"></i>Formulário de avaliação</h5>

                            <form action="{{ route('avaliacao.FinalizarAvaliacaoRevisorExterno', $artigo->id) }}" method="POST"
                                  @if($jaAvaliou) data-no-loading @endif>
                                @csrf

                                <input type="hidden" name="artigo_id" value="{{ $artigo->id }}">
                                <input type="hidden" name="revisor_externo_id" value="{{ auth()->id() }}">

                                <div class="mb-3">
                                    <label class="form-label">Comentário</label>
                                    <textarea class="form-control @error('comentario') is-invalid @enderror"
                                              name="comentario" rows="4"
                                              @if($jaAvaliou) readonly @endif>{{ old('comentario', $avaliacaoRevisorExterno->comentario ?? '') }}</textarea>
                                    @error('comentario')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Originalidade <span class="text-muted small">(1 a 5)</span></label>
                                    <input type="number" class="form-control criterio @error('criterio_originalidade') is-invalid @enderror"
                                           name="criterio_originalidade" min="1" max="5" required
                                           @if($jaAvaliou) readonly @endif
                                           value="{{ old('criterio_originalidade', $avaliacaoRevisorExterno->criterio_originalidade ?? '') }}">
                                    @error('criterio_originalidade')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Relevância <span class="text-muted small">(1 a 5)</span></label>
                                    <input type="number" class="form-control criterio @error('criterio_relevancia') is-invalid @enderror"
                                           name="criterio_relevancia" min="1" max="5" required
                                           @if($jaAvaliou) readonly @endif
                                           value="{{ old('criterio_relevancia', $avaliacaoRevisorExterno->criterio_relevancia ?? '') }}">
                                    @error('criterio_relevancia')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Clareza <span class="text-muted small">(1 a 5)</span></label>
                                    <input type="number" class="form-control criterio @error('criterio_clareza') is-invalid @enderror"
                                           name="criterio_clareza" min="1" max="5" required
                                           @if($jaAvaliou) readonly @endif
                                           value="{{ old('criterio_clareza', $avaliacaoRevisorExterno->criterio_clareza ?? '') }}">
                                    @error('criterio_clareza')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">
                                        Nota final <span class="text-muted small">(calculada automaticamente, máx. 15)</span>
                                    </label>
                                    <input type="number" class="form-control fw-bold"
                                           id="nota_final" name="nota_final"
                                           min="3" max="15" readonly
                                           value="{{ old('nota_final', $avaliacaoRevisorExterno->nota_final ?? '') }}">
                                </div>

                                @if($jaAvaliou)
                                    <button type="button" class="btn w-100 text-white disabled"
                                            style="background-color:#6c757d;" disabled>
                                        <i class="bi bi-check-circle me-1"></i>Avaliação já submetida
                                    </button>
                                @else
                                    <button type="submit" class="btn w-100 text-white" style="background-color:#011835;">
                                        <i class="bi bi-send me-1"></i>Enviar avaliação
                                    </button>
                                @endif
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </main>
    </div>

<script>
    function calcularNotaFinal() {
        @if(! $jaAvaliou)
        const o = parseInt(document.getElementById('criterio_originalidade')?.value) || 0;
        const r = parseInt(document.getElementById('criterio_relevancia')?.value) || 0;
        const c = parseInt(document.getElementById('criterio_clareza')?.value) || 0;
        const total = o + r + c;
        document.getElementById('nota_final').value = total > 0 ? total : '';
        @endif
    }

    document.querySelectorAll('.criterio').forEach(function (input) {
        input.addEventListener('input', calcularNotaFinal);
    });

    calcularNotaFinal();
</script>
@endsection
