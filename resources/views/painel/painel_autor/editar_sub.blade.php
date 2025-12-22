@extends('layouts.app_admin')
@section('editar_sub')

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
            <div class="container submissao-container">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 style="color: #011835">Edição de artigo</h3>
                </div>

                <form action="{{ route('submissao.update', $artigo->id) }}" method="post" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-section">
                        <div class="mb-3">
                            <label for="titulo" class="form-label">Título do Artigo</label>
                            <input type="text" class="form-control" id="titulo" name="titulo"
                                required maxlength="200" value="{{ old('titulo', $artigo->titulo) }}">
                            @error('titulo')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                
                        <div class="mb-3">
                            <label for="resumo" class="form-label">Resumo</label>
                            <textarea class="form-control" id="resumo" name="resumo" rows="4" required maxlength="2000">{{ old('resumo', $artigo->resumo) }}</textarea>
                            @error('resumo')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                
                        <div class="mb-3">
                            <label for="palavras" class="form-label">Palavras-chave (separadas por vírgula)</label>
                            <input type="text" class="form-control" id="palavras" name="palavras"
                                required maxlength="200" value="{{ old('palavras', $artigo->palavras) }}">
                            @error('palavras')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                
                        <div class="mb-3">
                            <label for="area" class="form-label">Área Temática</label>
                            <select class="form-select" id="area" name="area" required>
                                <option value="">Selecione...</option>
                                <option value="Ciências Exatas" {{ old('area', $artigo->area) == 'Ciências Exatas' ? 'selected' : '' }}>Ciências Exatas</option>
                                <option value="Ciências Humanas" {{ old('area', $artigo->area) == 'Ciências Humanas' ? 'selected' : '' }}>Ciências Humanas</option>
                                <option value="Ciências Biológicas" {{ old('area', $artigo->area) == 'Ciências Biológicas' ? 'selected' : '' }}>Ciências Biológicas</option>
                                <option value="Ciências Sociais" {{ old('area', $artigo->area) == 'Ciências Sociais' ? 'selected' : '' }}>Ciências Sociais</option>
                                <option value="Engenharias" {{ old('area', $artigo->area) == 'Engenharias' ? 'selected' : '' }}>Engenharias</option>
                                <option value="Saúde" {{ old('area', $artigo->area) == 'Saúde' ? 'selected' : '' }}>Saúde</option>
                                <option value="Outras" {{ old('area', $artigo->area) == 'Outras' ? 'selected' : '' }}>Outras</option>
                            </select>
                            @error('area')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                
                    <div class="form-section">
                        <h5 style="color: #011835;">Autores e Coautores</h5>
                
                        <div class="mb-3">
                            <label for="autor_nome" class="form-label">Nome do Autor Principal</label>
                            <input type="text" class="form-control" id="autor_nome" name="autor_nome"
                                required maxlength="100" value="{{ old('autor_nome', $artigo->autor_nome) }}">
                            @error('autor_nome')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                
                        <div class="mb-3">
                            <label for="autor_email" class="form-label">E-mail do Autor Principal</label>
                            <input type="email" class="form-control" id="autor_email" name="autor_email"
                                required maxlength="100" value="{{ old('autor_email', $artigo->autor_email) }}">
                            @error('autor_email')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                
                        <div class="mb-3">
                            <label for="coautores" class="form-label">Coautores (nome e e-mail, um por linha)</label>
                            <textarea class="form-control" id="coautores" name="coautores" rows="2" placeholder="Exemplo: Maria Oliveira - maria@email.com">{{ old('coautores', $artigo->coautores) }}</textarea>
                            @error('coautores')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                
                    <div class="form-section">
                        <h5 style="color: #011835;">Upload de Arquivos</h5>
                        <div class="mb-3">
                            <label for="manuscrito" class="form-label">Manuscrito (PDF)</label>
                            <input type="file" class="form-control" id="manuscrito" name="manuscrito" accept=".pdf" {{ $artigo->manuscrito ? '' : 'required' }}>
                        </div>
                
                        <div class="mb-3">
                            <label for="carta" class="form-label">Carta de Apresentação (opcional)</label>
                            <input type="file" class="form-control" id="carta" name="carta" accept=".pdf,.doc,.docx">
                        </div>
                
                        <div class="mb-3">
                            <label for="outros" class="form-label">Outros Arquivos (opcional)</label>
                            <input type="file" class="form-control" id="outros" name="outros" multiple>
                        </div>
                    </div>
                
                    <div class="form-section">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" value="1" id="originalidade" name="originalidade" {{ old('originalidade', $artigo->originalidade) ? 'checked' : '' }} required>
                            <label class="form-check-label" for="originalidade">
                                Declaro que este artigo é original, não foi publicado nem está sendo avaliado por outro periódico.
                            </label>
                        </div>
                        <button type="submit" class="btn w-100 text-white" style="background-color: #011835">Enviar Submissão</button>
                    </div>
                </form>                
            </div>
        </section>
    </main>
</div>
@endsection