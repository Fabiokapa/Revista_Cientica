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
                                <h2 class="page-title">Avaliação revisor</h2>
                                <p class="page-subtitle">avaliação do artigo aqui</p>
                            </div>
                        </div>
                    </div>
        
                    <div class="row g-4">
                        <!-- Lado esquerdo: dados do artigo -->
                        <div class="col-md-6">
                            <div class="card p-4 shadow-sm">
                                <h4 class="mb-3"><i class="fas fa-file-alt me-2"></i>Detalhes do artigo</h4>
                                <p><strong>Título: </strong>{{$artigo->titulo}}</p>
                                <p><strong>Área: </strong>{{$artigo->area}}</p>
                                <p><strong>Data de submissão: </strong>{{ optional($artigo->data_submissao)->format('d-m-Y') ?? '—' }}</p>
                                <p><strong>Resumo: </strong>{{$artigo->resumo}}</p>
                                <p class="text-muted small mt-3"><i class="fas fa-user-secret me-1"></i>Avaliação cega: a identidade do autor é ocultada para garantir imparcialidade.</p>
                            </div>
                        </div>

                        <!-- Lado direito: formulário de avaliação -->
                        <div class="col-md-6">
                            @php
                                $aguardaResposta = isset($convite) && $convite->pivot->aceitou_revisao === null;
                                $recusou        = isset($convite) && $convite->pivot->aceitou_revisao === 0;
                                $aceitou        = isset($convite) && $convite->pivot->aceitou_revisao === 1;
                            @endphp

                            @if($aguardaResposta)
                                <div class="card p-4 shadow-sm border-warning mb-3">
                                    <h4 class="mb-3"><i class="fas fa-handshake me-2"></i>Convite para revisão</h4>
                                    <p>Foi convidado para rever este artigo. Antes de avaliar, declare:</p>
                                    <form action="{{ route('artigos.responderConvite', $artigo->id) }}" method="POST">
                                        @csrf
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" id="declarou_sem_conflito" name="declarou_sem_conflito" value="1" required>
                                            <label class="form-check-label" for="declarou_sem_conflito">
                                                Declaro não ter conflito de interesses com os autores ou com o tema deste artigo.
                                            </label>
                                        </div>
                                        <div class="d-flex gap-2 mt-3">
                                            <button type="submit" name="aceitou_revisao" value="1" class="btn text-white" style="background-color:#198754;">
                                                Aceitar revisão
                                            </button>
                                            <button type="submit" name="aceitou_revisao" value="0" class="btn btn-outline-secondary"
                                                onclick="document.getElementById('declarou_sem_conflito').required = false;">
                                                Recusar
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            @endif

                            @if($recusou)
                                <div class="alert alert-secondary">Recusou o convite para rever este artigo.</div>
                            @endif

                            <div class="card p-4 shadow-sm" @if($aguardaResposta || $recusou) style="opacity:0.5;pointer-events:none;" @endif>
                                <h4 class="mb-3"><i class="fas fa-check-circle me-2"></i>Avaliação revisor</h4>
                                <form action="{{ isset($avaliacao) ? route('avaliacoes.update', $avaliacao->id) : route('avaliacoes.store') }}" method="POST" id="formAvaliacao">
                                    @csrf
                                    @if(isset($avaliacao))
                                        @method('PUT')
                                    @endif
                                
                                    <input type="hidden" name="artigo_id" value="{{ $artigo->id }}">
                                    <input type="hidden" name="revisor_id" value="{{ auth()->id() }}">
                                    <input type="hidden" name="data_avaliacao" value="{{ now()->format('Y-m-d') }}">
                                
                                    <div class="mb-3">
                                        <label for="comentarios" class="form-label">Comentário</label>
                                        <textarea class="form-control" id="comentarios" name="comentarios" rows="4" value="{{ old('comentarios', $avaliacao->comentarios ?? '') }}" required>{{$avaliacao->comentarios ?? ''}}</textarea>
                                    </div>
                                
                                    <div class="mb-3">
                                        <label for="criterio_originalidade" class="form-label">Originalidade (1 a 5)</label>
                                        <input type="number" class="form-control criterio" id="criterio_originalidade" min="1" max="5"  name="criterio_originalidade" min="1" max="5" value="{{ old('criterio_originalidade', $avaliacao->criterio_originalidade ?? '') }}" required>
                                    </div>
                                
                                    <div class="mb-3">
                                        <label for="criterio_relevancia" class="form-label">Relevância (1 a 5)</label>
                                        <input type="number" class="form-control criterio" id="criterio_relevancia" min="1" max="5" name="criterio_relevancia" min="1" max="5" value="{{ old('criterio_relevancia', $avaliacao->criterio_relevancia ?? '') }}" required>
                                    </div>
                                
                                    <div class="mb-3">
                                        <label for="criterio_clareza" class="form-label">Clareza (1 a 5)</label>
                                        <input type="number" class="form-control criterio" id="criterio_clareza"  min="1" max="5" name="criterio_clareza" min="1" max="5" value="{{ old('criterio_clareza', $avaliacao->criterio_clareza ?? 'N/A') }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="nota_final" class="form-label">Nota Final (0 a 15) — calculada automaticamente</label>
                                        <input type="number" class="form-control" id="nota_final" name="nota_final" min="0" max="15" readonly value="{{ old('nota_final', $avaliacao->nota_final ?? '') }}">
                                    </div>

                                    @if (in_array($artigo->status, ['submetido', 'revisão']))
                                        <button type="submit" class="btn w-100 text-white" style="background-color: #011835">Enviar avaliação</button>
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
            let originalidade = parseInt(document.getElementById("criterio_originalidade").value) || 0;
            let relevancia = parseInt(document.getElementById("criterio_relevancia").value) || 0;
            let clareza = parseInt(document.getElementById("criterio_clareza").value) || 0;
    
            // Soma os critérios
            let soma = originalidade + relevancia + clareza;
            document.getElementById("nota_final").value = soma;
        }
    
        document.querySelectorAll(".criterio").forEach(input => {
            input.addEventListener("input", calcularNotaFinal);
        });
    
        // Calcula ao carregar a página se já tiver valores
        calcularNotaFinal();
    </script>
@endsection