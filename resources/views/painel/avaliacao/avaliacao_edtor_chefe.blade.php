@extends('layouts.app_admin')
@section('detalhes_avaliacao_artigo')

    <!-- Sidebar -->
@include('components.sidebar')
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <!-- Main Content -->
    <div class="main-content">

            <!-- Topbar -->
            @include('components.topbar_app')


            <br>


            <!-- Alertas -->
            @include('components.alert')

        <!-- Content Area -->
        <main class="content-area">
            <section>
                <div class="container">
                    <!-- Page Header -->
                    <div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="page-title">Decisões do editor-chefe</h2>
                                <p class="page-subtitle">Avaliação do artigo...</p>
                            </div>
                            <a href="{{ url()->previous() }}" class="btn text-white" style="background-color:#ffbb70;">
                                Voltar
                            </a>
                        </div>
                    </div>
            
                    <div class="card shadow rounded">
                        <div class="card-body">
                            <div class="row">
                                <!-- Coluna Esquerda: Dados do Artigo -->
                                <div class="col-md-8 border-end">
                                    <h3 class="card-title text-dark mb-3 fw-bold text-uppercase">{{ $artigo->titulo }}</h3>
        
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <strong>Autor:</strong> {{ $artigo->autor->nome ?? 'N/A' }}
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Email do Autor:</strong> {{ $artigo->autor_email }}
                                        </div>
                                    </div>
        
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <strong>Área:</strong> {{ $artigo->area }}
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Status:</strong>
                                            @switch(strtolower($artigo->status))
                                                @case('aprovado')
                                                    <span class="badge bg-success">{{ ucfirst($artigo->status) }}</span>
                                                    @break
                                                @case('rejeitado')
                                                    <span class="badge bg-danger">{{ ucfirst($artigo->status) }}</span>
                                                    @break
                                                @case('revisão')
                                                    <span class="badge bg-info text-dark">{{ ucfirst($artigo->status) }}</span>
                                                    @break
                                                @case('avaliação')
                                                    <span class="badge bg-primary">{{ ucfirst($artigo->status) }}</span>
                                                    @break
                                                @case('submetido')
                                                    <span class="badge bg-warning text-dark">{{ ucfirst($artigo->status) }}</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-secondary">{{ ucfirst($artigo->status ?? 'Indefinido') }}</span>
                                            @endswitch
                                        </div>
                                    </div>
        
                                    <div class="mb-3">
                                        <strong>Resumo:</strong>
                                        <p class="text-muted mt-2">{{ $artigo->resumo }}</p>
                                    </div>
        
                                    <div class="mb-3">
                                        <strong>Palavras-chave:</strong>
                                        <span class="text-secondary">{{ $artigo->palavras }}</span>
                                    </div>
        
                                    <div class="mb-3">
                                        <strong>Declaração de Originalidade:</strong>
                                        <p>
                                            @if($artigo->originalidade == 1)
                                                Sim
                                            @elseif($artigo->originalidade == 0)
                                                Não
                                            @else
                                                Não disponível
                                            @endif
                                        </p>
                                    </div>
        
                                    <div class="mb-3">
                                        <strong>Coautores:</strong>
                                        @if($artigo->coautores->isEmpty())
                                            <p class="text-muted">Nenhum</p>
                                        @else
                                            <ul class="list-unstyled small mb-0">
                                                @foreach($artigo->coautores as $coautor)
                                                    <li>
                                                        {{ $coautor->ordem }}. {{ $coautor->nome }}
                                                        <span class="text-muted">&lt;{{ $coautor->email }}&gt;</span>
                                                        @if($coautor->autor_correspondente)
                                                            <span class="badge bg-info text-dark">Correspondente</span>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>

                                    <div class="mb-3">
                                        <strong>Avaliação revisor:</strong>
                                        <p>{{ optional($artigo->avaliacoes->where('current', true)->last())->veredito_revisor ?? 'Nenhum' }}</p>
                                    </div>
                                </div>
                                
                                <!-- Coluna Direita: Formulário de Atualização -->
                                <div class="col-md-4">
                                    <!-- Coluna Direita: Botões de Documentos -->
                                    <div class=" d-flex flex-column gap-3">
                                        <button class="btn btn-outline-secondary w-100" data-bs-toggle="offcanvas" data-bs-target="#verManuscrito">
                                            Ver manuscrito
                                        </button>
                                        @if($artigo->carta)
                                        <button class="btn btn-outline-secondary w-100" data-bs-toggle="offcanvas" data-bs-target="#verCarta">
                                            Ver Carta
                                        </button>
                                        @endif
                                        @if(is_array($artigo->outros) && count($artigo->outros) > 0)
                                        <button class="btn btn-outline-secondary w-100" data-bs-toggle="offcanvas" data-bs-target="#verOutros">
                                            Ver outros documentos
                                        </button>
                                        @endif
                                    </div>
        
                                    <!-- Coluna Direita: Formulário de Atualização -->
                                    <form class="mt-5" action="{{ route('painel.avaliacao.finalizar', $artigo->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="mb-3">
                                            <label for="status" class="form-label">Decisão do editor-chefe</label>
                                            <select class="form-select" id="status" name="status" required>
                                                <option value="">-- Selecione --</option>
                                                <option value="Aceito" {{ $artigo->status == 'Aceito' ? 'selected' : '' }}>Aceitar para publicação</option>
                                                <option value="Rejeitado" {{ $artigo->status == 'Rejeitado' ? 'selected' : '' }}>Rejeitar artigo</option>
                                            </select>
                                            @error('status') <span class="text-danger small">{{ $message }}</span> @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="parecer_editor" class="form-label">Parecer do editor (carta de decisão)</label>
                                            <textarea class="form-control" id="parecer_editor" name="parecer_editor" rows="6"
                                                placeholder="Fundamente a decisão. Este texto será incluído na notificação ao autor.">{{ old('parecer_editor', $artigo->parecer_editor) }}</textarea>
                                            <small class="text-muted">Opcional, mas recomendado em rejeições.</small>
                                            @error('parecer_editor') <span class="text-danger small">{{ $message }}</span> @enderror
                                        </div>

                                        <button type="submit" class="btn w-100 text-white" style="background-color:#011835;"
                                            onclick="return confirm('Confirmar decisão? O autor e os coautores serão notificados.');">
                                            Finalizar e notificar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        
            <!-- Offcanvas Manuscrito -->
            <div class="offcanvas offcanvas-end w-75" tabindex="-1" id="verManuscrito">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Manuscrito</h5>
                    <div class="d-flex align-items-center gap-2 ms-auto">
                        <a href="{{ route('artigos.pdf', [$artigo->id, 'manuscrito']) }}" target="_blank"
                           class="btn btn-sm btn-outline-secondary" title="Abrir em nova aba">
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                        <a href="{{ route('artigos.pdf', [$artigo->id, 'manuscrito']) }}" download
                           class="btn btn-sm btn-outline-secondary" title="Descarregar">
                            <i class="bi bi-download"></i>
                        </a>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                    </div>
                </div>
                <div class="offcanvas-body p-0" style="height:calc(100% - 56px);">
                    <iframe src="{{ route('artigos.pdf', [$artigo->id, 'manuscrito']) }}"
                            width="100%"
                            style="height:100%;min-height:600px;border:0;"
                            allowfullscreen>
                    </iframe>
                </div>
            </div>
        
            <!-- Offcanvas Carta -->
            @if($artigo->carta)
            <div class="offcanvas offcanvas-end w-75" tabindex="-1" id="verCarta">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Carta</h5>
                    <div class="d-flex align-items-center gap-2 ms-auto">
                        <a href="{{ route('artigos.pdf', [$artigo->id, 'carta']) }}" target="_blank"
                           class="btn btn-sm btn-outline-secondary" title="Abrir em nova aba">
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                        <a href="{{ route('artigos.pdf', [$artigo->id, 'carta']) }}" download
                           class="btn btn-sm btn-outline-secondary" title="Descarregar">
                            <i class="bi bi-download"></i>
                        </a>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                    </div>
                </div>
                <div class="offcanvas-body p-0" style="height:calc(100% - 56px);">
                    <iframe src="{{ route('artigos.pdf', [$artigo->id, 'carta']) }}"
                            width="100%"
                            style="height:100%;min-height:600px;border:0;"
                            allowfullscreen>
                    </iframe>
                </div>
            </div>
            @endif

            <!-- Offcanvas Outros -->
            @php $outrosChefe = is_array($artigo->outros) ? $artigo->outros : []; @endphp
            @if(count($outrosChefe) > 0)
            <div class="offcanvas offcanvas-end w-75" tabindex="-1" id="verOutros">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Outros Documentos</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body">
                    @foreach($outrosChefe as $index => $caminho)
                        <p class="mb-2 fw-semibold">Documento {{ $index + 1 }}</p>
                        <iframe src="{{ asset('storage/' . $caminho) }}" width="100%" height="500px" class="mb-3"></iframe>
                    @endforeach
                </div>
            </div>
            @endif
        </main>
    </div>
@endsection
