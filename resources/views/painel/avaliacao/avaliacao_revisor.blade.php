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
                    <h2 class="page-title mb-0">Avaliação — Revisor Interno</h2>
                    <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Voltar
                    </a>
                </div>

                @php
                    $jaAvaliou      = ! is_null($avaliacao);
                    $aguardaResposta = isset($convite) && $convite->pivot->aceitou_revisao === null;
                    $recusou        = isset($convite) && $convite->pivot->aceitou_revisao === 0;
                @endphp

                @if($jaAvaliou)
                    <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <div>
                            <strong>Avaliação já submetida</strong> em
                            {{ $avaliacao->updated_at->format('d/m/Y \à\s H:i') }}.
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

                        <!-- Convite pendente -->
                        @if($aguardaResposta)
                            <div class="card p-4 shadow-sm border-warning mb-3">
                                <h5 class="mb-3"><i class="bi bi-handshake me-2"></i>Convite para revisão</h5>
                                <p>Foi convidado para rever este artigo. Antes de avaliar, declare:</p>
                                <form action="{{ route('artigos.responderConvite', $artigo->id) }}" method="POST">
                                    @csrf
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox"
                                               id="declarou_sem_conflito" name="declarou_sem_conflito" value="1" required>
                                        <label class="form-check-label" for="declarou_sem_conflito">
                                            Declaro não ter conflito de interesses com os autores ou com o tema deste artigo.
                                        </label>
                                    </div>
                                    <div class="d-flex gap-2 mt-3">
                                        <button type="submit" name="aceitou_revisao" value="1"
                                                class="btn text-white" style="background-color:#198754;">
                                            <i class="bi bi-check-lg me-1"></i>Aceitar revisão
                                        </button>
                                        <button type="submit" name="aceitou_revisao" value="0"
                                                class="btn btn-outline-secondary"
                                                onclick="document.getElementById('declarou_sem_conflito').required = false;">
                                            Recusar
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endif

                        @if($recusou)
                            <div class="alert alert-secondary">
                                <i class="bi bi-x-circle me-1"></i>Recusou o convite para rever este artigo.
                            </div>
                        @endif

                        <!-- Card de avaliação (bloqueado se recusou ou aguarda resposta) -->
                        <div class="card p-4 shadow-sm"
                             @if($aguardaResposta || $recusou) style="opacity:0.5;pointer-events:none;" @endif>
                            <h5 class="mb-3"><i class="bi bi-clipboard-check me-2"></i>Formulário de avaliação</h5>

                            <form action="{{ $jaAvaliou ? route('avaliacoes.update', $avaliacao->id) : route('avaliacoes.store') }}"
                                  method="POST"
                                  @if($jaAvaliou) data-no-loading @endif>
                                @csrf
                                @if($jaAvaliou)
                                    @method('PUT')
                                @endif

                                <input type="hidden" name="artigo_id" value="{{ $artigo->id }}">
                                <input type="hidden" name="revisor_id" value="{{ auth()->id() }}">

                                <div class="mb-3">
                                    <label class="form-label">Comentário</label>
                                    <textarea class="form-control @error('comentarios') is-invalid @enderror"
                                              name="comentarios" rows="4"
                                              @if($jaAvaliou) readonly @endif>{{ old('comentarios', $avaliacao->comentarios ?? '') }}</textarea>
                                    @error('comentarios')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Originalidade <span class="text-muted small">(1 a 5)</span></label>
                                    <input type="number" class="form-control criterio @error('criterio_originalidade') is-invalid @enderror"
                                           name="criterio_originalidade" min="1" max="5" required
                                           @if($jaAvaliou) readonly @endif
                                           value="{{ old('criterio_originalidade', $avaliacao->criterio_originalidade ?? '') }}">
                                    @error('criterio_originalidade')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Relevância <span class="text-muted small">(1 a 5)</span></label>
                                    <input type="number" class="form-control criterio @error('criterio_relevancia') is-invalid @enderror"
                                           name="criterio_relevancia" min="1" max="5" required
                                           @if($jaAvaliou) readonly @endif
                                           value="{{ old('criterio_relevancia', $avaliacao->criterio_relevancia ?? '') }}">
                                    @error('criterio_relevancia')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Clareza <span class="text-muted small">(1 a 5)</span></label>
                                    <input type="number" class="form-control criterio @error('criterio_clareza') is-invalid @enderror"
                                           name="criterio_clareza" min="1" max="5" required
                                           @if($jaAvaliou) readonly @endif
                                           value="{{ old('criterio_clareza', $avaliacao->criterio_clareza ?? '') }}">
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
                                           value="{{ old('nota_final', $avaliacao->nota_final ?? '') }}">
                                </div>

                                @if($jaAvaliou)
                                    <button type="button" class="btn w-100 text-white disabled"
                                            style="background-color:#6c757d;" disabled>
                                        <i class="bi bi-check-circle me-1"></i>Avaliação já submetida
                                    </button>
                                @elseif(in_array($artigo->status, ['submetido', 'revisão', 'avaliação']))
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
