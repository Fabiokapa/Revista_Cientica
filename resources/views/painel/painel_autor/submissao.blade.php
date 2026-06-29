@extends('layouts.app_admin')
@section('submissao_artigo')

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
                    <h2 class="mb-4" style="color: #011835;">Submissão de artigo</h2>
                    <form action="{{route('autor.submissao')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-section">
                            <div class="mb-3">
                                <label for="titulo" class="form-label">Título do Artigo</label>
                                <input type="text" class="form-control" id="titulo" name="titulo" required maxlength="200" value="{{old('titulo')}}">
                                @error('titulo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="resumo" class="form-label">Resumo</label>
                                <textarea class="form-control" id="resumo" name="resumo" rows="4" required maxlength="2000">{{ old('resumo') }}</textarea>
                                @error('resumo')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="palavras" class="form-label">Palavras-chave <span class="text-muted fw-normal">(separadas por vírgula)</span></label>
                                    <input type="text" class="form-control @error('palavras') is-invalid @enderror"
                                           id="palavras" name="palavras" maxlength="500"
                                           placeholder="Ex: ensino, pesquisa, inovação"
                                           value="{{ old('palavras') }}">
                                    @error('palavras')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="keywords" class="form-label">Keywords <span class="text-muted fw-normal">(comma separated)</span></label>
                                    <input type="text" class="form-control @error('keywords') is-invalid @enderror"
                                           id="keywords" name="keywords" maxlength="500"
                                           placeholder="Ex: education, research, innovation"
                                           value="{{ old('keywords') }}">
                                    @error('keywords')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="area" class="form-label">Área Temática</label>
                                <select class="form-select" id="area" name="area" required>
                                    <option value="">Selecione...</option>
                                    <option value="ciencias exatas">Ciências Exatas</option>
                                    <option value="ciencias humanas">Ciências Humanas</option>
                                    <option>Ciências Biológicas</option>
                                    <option>Ciências Sociais</option>
                                    <option>Engenharias</option>
                                    <option>Saúde</option>
                                    <option>Outras</option>
                                </select>
                                @error('area')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                            </div>
                        </div>
                        
                        <div class="form-section">
                            <h5 style="color: #011835;">Autores e Coautores</h5>
                            
                            <div class="mb-3">
                                <label for="autor_nome" class="form-label">Nome do Autor Principal</label>
                                <input type="text" class="form-control" id="autor_nome" name="autor_nome" required maxlength="100" value="{{old('autor_nome')}}">
                                @error('autor_nome')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="autor_email" class="form-label">E-mail do Autor Principal</label>
                                <input type="email" class="form-control" id="autor_email" name="autor_email" required maxlength="100" value="{{old('autor_email')}}" required>
                                @error('autor_email')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>

                            <div class="mb-3" x-data='{ coautores: @json(old("coautores", [])) }'>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label mb-0">Coautores</label>
                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                        @click="coautores.push({ nome: '', email: '', orcid: '', instituicao: '', autor_correspondente: false })">
                                        + Adicionar coautor
                                    </button>
                                </div>

                                <p class="text-muted small mb-2">Cada coautor receberá notificações sobre o estado do artigo. ORCID é opcional mas recomendado para indexação.</p>

                                <template x-if="coautores.length === 0">
                                    <p class="text-muted small fst-italic">Nenhum coautor adicionado.</p>
                                </template>

                                <template x-for="(coautor, i) in coautores" :key="i">
                                    <div class="card p-3 mb-2 border bg-light">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <strong x-text="'Coautor ' + (i + 1)"></strong>
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                @click="coautores.splice(i, 1)">
                                                Remover
                                            </button>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-md-6">
                                                <input type="text" class="form-control"
                                                    :name="`coautores[${i}][nome]`"
                                                    placeholder="Nome completo"
                                                    x-model="coautor.nome" required>
                                            </div>
                                            <div class="col-md-6">
                                                <input type="email" class="form-control"
                                                    :name="`coautores[${i}][email]`"
                                                    placeholder="Email"
                                                    x-model="coautor.email" required>
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" class="form-control"
                                                    :name="`coautores[${i}][orcid]`"
                                                    placeholder="ORCID (0000-0000-0000-0000)"
                                                    pattern="\d{4}-\d{4}-\d{4}-\d{3}[\dX]"
                                                    x-model="coautor.orcid">
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" class="form-control"
                                                    :name="`coautores[${i}][instituicao]`"
                                                    placeholder="Instituição"
                                                    x-model="coautor.instituicao">
                                            </div>
                                            <div class="col-12">
                                                <input type="hidden" :name="`coautores[${i}][autor_correspondente]`" value="0">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input"
                                                        :id="`coautor_${i}_correspondente`"
                                                        :name="`coautores[${i}][autor_correspondente]`"
                                                        value="1"
                                                        x-model="coautor.autor_correspondente">
                                                    <label class="form-check-label" :for="`coautor_${i}_correspondente`">
                                                        Autor correspondente
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>

                                @error('coautores')
                                    <span class="text-danger d-block mt-1">{{ $message }}</span>
                                @enderror
                                @foreach ($errors->get('coautores.*') as $key => $messages)
                                    @foreach ($messages as $message)
                                        <span class="text-danger d-block small">{{ $key }}: {{ $message }}</span>
                                    @endforeach
                                @endforeach
                            </div>
                        </div>

                        <div class="form-section">
                            <h5 style="color: #011835;">Upload de Arquivos</h5>
                            <div class="mb-3">
                                <label for="manuscrito" class="form-label">Manuscrito (PDF)</label>
                                <input type="file" class="form-control" id="manuscrito" name="manuscrito" accept=".pdf" required>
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
                                <input class="form-check-input" type="checkbox" value="1" id="originalidade" name="originalidade" required>
                                <label class="form-check-label" for="originalidade">
                                    Declaro que este artigo é original, não foi publicado nem está sendo avaliado por outro periódico.
                                </label>
                            </div>
                            <button type="submit" class="btn w-100 text-white" style="background-color: #011835">Enviar submissão</button>
                        </div>
                    </form>
                </div>
            </section>
        </main>
    </div>
@endsection