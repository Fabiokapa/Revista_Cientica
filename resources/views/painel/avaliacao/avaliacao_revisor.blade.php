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
                                <h2 class="page-title">Avaliação revisor</h2>
                                <p class="page-subtitle">avaliação do artigo aqui...</p>
                            </div>
                            <a href="{{ route('artigos.show', $artigo->id) }}" class="btn text-white" style="background-color:#ffbb70;">
                                voltar
                            </a>
                        </div>
                    </div>
        
                    <div class="row g-4">
                        <!-- Lado esquerdo: dados do artigo -->
                        <div class="col-md-6">
                            <div class="card p-4 shadow-sm">
                                <h4 class="mb-3"><i class="fas fa-file-alt me-2"></i>Detalhes do artigo</h4>
                                <p><strong>Título: </strong>{{$artigo->titulo}}</p>
                                <p><strong>Autor: </strong> {{$artigo->autor_nome}}</p>
                                <p><strong>Data de submissão: </strong> 15-07-2025</p>
                                <p><strong>Resumo: </strong>{{$artigo->resumo}}</p>
                            </div>
                        </div>

                        <!-- Lado direito: formulário de avaliação -->
                        <div class="col-md-6">
                            <div class="card p-4 shadow-sm">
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
                                        <label for="nota_final" class="form-label">Nota Final (0 a 10)</label>
                                        <input type="number" class="form-control" id="nota_final" name="nota_final" min="0" max="10" readonly value="{{ old('nota_final', $avaliacao->nota_final ?? '') }}">
                                    </div>                                
                                    
                                    @if ($artigo->status == 'submetido' || $artigo->status == 'avaliação' || $artigo->status == 'revisado')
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