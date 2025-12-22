@extends('layouts.app_admin')
@section('editar_submissao')

   <!-- Sidebar -->
   @include('components.sidebar_app')


    <!-- Main Content -->
    <div class="main-content">

    <!-- Topbar -->
    @include('components.topbar')

    <main class="content-area">
        
        <!-- Alertas -->
        @include('components.alert')

        <section class="section">
            <div class="container">

                <div class="row g-4">
                    <div class="col-md-12">
                        <h3 class="mb-4" style="color: #011835;">Avaliação do artigo</h3>

                        <form action="{{ route('autor.submissao.SubmissaoActualizar', $artigo->id) }}" 
                            method="POST" enctype="multipart/form-data" autocomplete="off" id="formAvaliacao">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                {{-- COLUNA AVALIAÇÕES --}}
                                <div class="form-section col-md-6">
                                    {{-- COMENTÁRIOS DOS REVISORES --}}
                                    <div class="mb-3">
                                    
                                        @forelse ($avaliacoes as $avaliacao)
                                            <div class="card shadow-sm mb-2 border-0">
                                                <div class="card-body p-3">
                                                    <p class="mb-1"><strong>Comentário:</strong> {{ $avaliacao->comentarios }}</p>
                                                    <small class="text-muted">
                                                        {{ \Carbon\Carbon::parse($avaliacao->data_avaliacao)->format('d-m-Y') }}
                                                    </small>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="alert alert-light text-muted border">
                                                <i class="bi bi-info-circle"></i> Nenhum comentário disponível.
                                            </div>
                                        @endforelse
                                    </div>
                                    

                                    {{-- NOVO COMENTÁRIO --}}
                                    <div class="mb-3">
                                        <label for="comentarios" class="form-label">Novo comentário</label>
                                        <textarea class="form-control" id="comentarios" name="comentarios" rows="4"></textarea>
                                    </div>
                                </div>

                                {{-- HIDDEN CAMPOS --}} 
                                <input type="hidden" name="revisor_id" value="{{ $artigo->revisor_id}}"> 
                        
                                {{-- COLUNA DADOS DO ARTIGO --}}
                                <div class="col-md-6">
                                    {{-- DADOS DO ARTIGO --}}
                                    <div class="form-section">
                                        <div class="mb-3">
                                            <label for="titulo" class="form-label">Título do Artigo</label>
                                            <input type="text" class="form-control" id="titulo" name="titulo"
                                                value="{{ old('titulo', $artigo->titulo) }}" required maxlength="200">
                                                @error('titulo') <span class="text-danger">{{$message}}</span> @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="resumo" class="form-label">Resumo</label>
                                            <textarea class="form-control" id="resumo" name="resumo" rows="4" required maxlength="2000">{{ old('resumo', $artigo->resumo) }}</textarea>
                                            @error('resumo') <span class="text-danger">{{$message}}</span> @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="palavras" class="form-label">Palavras-chave</label>
                                            <input type="text" class="form-control" id="palavras" name="palavras"
                                                value="{{ old('palavras', $artigo->palavras) }}" required maxlength="200">
                                            @error('palavras') <span class="text-danger">{{$message}}</span> @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="area" class="form-label">Área Temática</label>
                                            <select class="form-select" id="area" name="area" required>
                                                <option value="">Selecione...</option>
                                                @foreach (['Ciências Exatas','Ciências Humanas','Ciências Biológicas','Ciências Sociais','Engenharias','Saúde','Outras'] as $area)
                                                    <option value="{{ $area }}" {{ old('area', $artigo->area) == $area ? 'selected' : '' }}>
                                                        {{ $area }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('area') <span class="text-danger">{{$message}}</span> @enderror
                                        </div>
                                    </div>

                                    {{-- AUTORES --}}
                                    <div class="form-section">
                                        <h5 style="color: #011835;">Autores e Coautores</h5>
                                        <div class="mb-3">
                                            <label for="autor_nome" class="form-label">Nome do Autor Principal</label>
                                            <input type="text" class="form-control" id="autor_nome" name="autor_nome"
                                                value="{{ old('autor_nome', $artigo->autor_nome) }}" required maxlength="100">
                                            @error('autor_nome') <span class="text-danger">{{$message}}</span> @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="autor_email" class="form-label">E-mail do Autor Principal</label>
                                            <input type="email" class="form-control" id="autor_email" name="autor_email"
                                                value="{{ old('autor_email', $artigo->autor_email) }}" required maxlength="100">
                                            @error('autor_email') <span class="text-danger">{{$message}}</span> @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="coautores" class="form-label">Coautores</label>
                                            <textarea class="form-control" id="coautores" name="coautores" rows="2">{{ old('coautores', $artigo->coautores) }}</textarea>
                                            @error('coautores') <span class="text-danger">{{$message}}</span> @enderror
                                        </div>
                                    </div>

                                    {{-- UPLOAD --}}
                                    <div class="form-section">
                                        <h5 style="color: #011835;">Upload de Arquivos</h5>
                                        <div class="mb-3">
                                            <label for="manuscrito" class="form-label">Manuscrito (PDF)</label>
                                            <input type="file" class="form-control" id="manuscrito" name="manuscrito" accept=".pdf">
                                        </div>
                                        <div class="mb-3">
                                            <label for="carta" class="form-label">Carta de Apresentação (opcional)</label>
                                            <input type="file" class="form-control" id="carta" name="carta" accept=".pdf,.doc,.docx">
                                        </div>
                                        <div class="mb-3">
                                            <label for="outros" class="form-label">Outros Arquivos (opcional)</label>
                                            <input type="file" class="form-control" id="outros" name="outros[]" multiple>
                                        </div>
                                    </div>

                                    {{-- DECLARAÇÃO --}}
                                    <div class="form-section">
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" value="1" id="originalidade" name="originalidade" required>
                                            <label class="form-check-label" for="originalidade">
                                                Declaro que este artigo é original e não foi publicado em outro periódico.
                                            </label>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn w-100 text-white" style="background-color: #011835">Enviar avaliação</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </section>
    </main>
</div>
@endsection
