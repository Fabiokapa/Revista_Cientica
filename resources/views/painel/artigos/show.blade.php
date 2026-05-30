@extends('layouts.app_admin')
@section('admin_detalhes_artigo')


    <!-- Sidebar -->
    @include('components.sidebar')


    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        @include('components.topbar_app')

        <!-- Content Area -->
        <main class="content-area">
            <section>
                <div class="container">
                    <!-- Page Header -->
                    <div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="page-title">Dados do artigo</h2>
                                <p class="page-subtitle">Visualize os dados do artigo aqui</p>
                            </div>
                        </div>
                    </div>
        
                    <div class="card shadow rounded">
                        <div class="card-body">
                            <div class="row">
                                <!-- Coluna Esquerda: Dados -->
                                <div class="col-md-8 border-end p-5">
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
                                                    <span class="badge bg-success status-badge">{{ ucfirst($artigo->status) }}</span>
                                                @break
        
                                                @case('rejeitado')
                                                    <span class="badge bg-danger status-badge">{{ ucfirst($artigo->status) }}</span>
                                                @break
        
                                                @case('revisão')
                                                    <span class="badge bg-info status-badge">{{ ucfirst($artigo->status) }}</span>
                                                @break
        
                                                @case('avaliação')
                                                    <span class="badge bg-primary status-badge">{{ ucfirst($artigo->status) }}</span>
                                                @break
        
                                                @case('submetido')
                                                    <span class="badge bg-warning status-badge">{{ ucfirst($artigo->status) }}</span>
                                                @break
        
                                                @default
                                                    <span class="badge bg-secondary status-badge">{{ ucfirst($artigo->status ?? 'Indefinido') }}</span>
                                        @endswitch
                                        </div>
                                    </div>
        
                                    <div class="mb-3">
                                        <strong>Resumo</strong>
                                        <p class="text-muted mt-2">{{ $artigo->resumo }}</p>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <strong>Originalidade</strong>
                                            <br/>
                                            @if($artigo->originalidade == 1)
                                                Sim
                                            @elseif($artigo->originalidade == 0)
                                                Não
                                            @else
                                                Não disponível
                                            @endif
                                        </div>
                                    </div>
        
                                    <div class="mb-3">
                                        <strong>Coautores</strong>
                                        @if($artigo->coautores->isEmpty())
                                            <p class="text-muted">Nenhum</p>
                                        @else
                                            <ul class="list-unstyled mb-0">
                                                @foreach($artigo->coautores as $coautor)
                                                    <li>
                                                        {{ $coautor->ordem }}. <strong>{{ $coautor->nome }}</strong>
                                                        <span class="text-muted">&lt;{{ $coautor->email }}&gt;</span>
                                                        @if($coautor->orcid)
                                                            · ORCID <code>{{ $coautor->orcid }}</code>
                                                        @endif
                                                        @if($coautor->instituicao)
                                                            · {{ $coautor->instituicao }}
                                                        @endif
                                                        @if($coautor->autor_correspondente)
                                                            <span class="badge bg-info text-dark">Correspondente</span>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>

                                    {{-- Revisores e editor (visível conforme tipo) --}}
                                    <div class="row mb-3">
                                        @auth
                                            @if(in_array(Auth::user()->tipo, ['editor_chefe', 'editor', 'revisor']))
                                                <div class="col-md-6">
                                                    <strong>Revisores internos</strong>
                                                    @if($revisores_internos->isEmpty())
                                                        <p class="text-muted">Nenhum</p>
                                                    @else
                                                        <ul class="list-unstyled small mb-0">
                                                            @foreach($revisores_internos as $r)
                                                                <li>
                                                                    {{ $r->name }}
                                                                    @if($r->pivot->aceitou_revisao === null)
                                                                        <span class="badge bg-warning text-dark">Aguarda resposta</span>
                                                                    @elseif($r->pivot->aceitou_revisao)
                                                                        <span class="badge bg-success">Aceitou</span>
                                                                    @else
                                                                        <span class="badge bg-secondary">Recusou</span>
                                                                    @endif
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @endif
                                                </div>
                                            @endif

                                            @if(in_array(Auth::user()->tipo, ['editor_chefe', 'revisor_externo']))
                                                <div class="col-md-6">
                                                    <strong>Revisores externos</strong>
                                                    @if($revisores_externos->isEmpty())
                                                        <p class="text-muted">Nenhum</p>
                                                    @else
                                                        <ul class="list-unstyled small mb-0">
                                                            @foreach($revisores_externos as $r)
                                                                <li>
                                                                    {{ $r->name }}
                                                                    @if($r->pivot->aceitou_revisao === null)
                                                                        <span class="badge bg-warning text-dark">Aguarda resposta</span>
                                                                    @elseif($r->pivot->aceitou_revisao)
                                                                        <span class="badge bg-success">Aceitou</span>
                                                                    @else
                                                                        <span class="badge bg-secondary">Recusou</span>
                                                                    @endif
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @endif
                                                </div>
                                            @endif
                                        @endauth
                                    </div>

                                    <div class="row mb-3">
                                        @auth
                                            @if(in_array(Auth::user()->tipo, ['editor_chefe', 'editor']))
                                                <div class="col-md-6">
                                                    <strong>Editor</strong>
                                                    <p>{{ $editor_cientifico->name ?? 'Nenhum' }}</p>
                                                </div>
                                            @endif
                                        @endauth
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <strong>Data Submissão</strong>
                                            <p>
                                                {{ $artigo->data_submissao ?? 'Nenhum' }}
                                            </p>
                                        </div>
                                    </div>

                                    {{-- Métricas do artigo --}}
                                    <div class="row g-3 mb-3 mt-3 pt-3 border-top">
                                        <div class="col-12">
                                            <h6 class="text-uppercase text-muted mb-2" style="letter-spacing:.05em;">Métricas</h6>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="p-3 bg-light rounded h-100">
                                                <div class="text-muted small">Acessos</div>
                                                <div class="fs-4 fw-bold">{{ number_format($artigo->acessos ?? 0, 0, ',', '.') }}</div>
                                                <div class="small text-muted">Automático</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="p-3 bg-light rounded h-100">
                                                <div class="text-muted small">Downloads</div>
                                                <div class="fs-4 fw-bold">{{ number_format($artigo->downloads ?? 0, 0, ',', '.') }}</div>
                                                <div class="small text-muted">Automático</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="p-3 bg-light rounded h-100">
                                                <div class="text-muted small">Citações</div>
                                                @auth
                                                    @if (Auth::user()->tipo === 'editor_chefe')
                                                        <form method="POST" action="{{ route('artigos.citacoes.update', $artigo->id) }}" class="d-flex gap-2 align-items-center mt-1">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="number" name="citacoes" min="0" step="1"
                                                                   value="{{ old('citacoes', $artigo->citacoes ?? 0) }}"
                                                                   class="form-control form-control-sm @error('citacoes') is-invalid @enderror"
                                                                   style="max-width:120px;" required>
                                                            <button type="submit" class="btn btn-sm text-white" style="background:#011835;">
                                                                <i class="bi bi-check2"></i>
                                                            </button>
                                                        </form>
                                                        @error('citacoes')
                                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                                        @enderror
                                                        <div class="small text-muted mt-1">Editável (editor-chefe)</div>
                                                    @else
                                                        <div class="fs-4 fw-bold">{{ number_format($artigo->citacoes ?? 0, 0, ',', '.') }}</div>
                                                        <div class="small text-muted">Manual</div>
                                                    @endif
                                                @endauth
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Coluna Direita: Botões de Documentos -->
                                <div class="col-md-4 d-flex flex-column gap-3 p-5">
                                    <button class="btn w-100" style="background: #011835; color: white" data-bs-toggle="offcanvas" data-bs-target="#verManuscrito">
                                        Ver manuscrito
                                    </button>
                                    <button class="btn w-100" style="background: #011835; color: white" data-bs-toggle="offcanvas" data-bs-target="#verCarta">
                                        Ver carta
                                    </button>
                                    <button class="btn w-100" style="background: #011835; color: white" data-bs-toggle="offcanvas" data-bs-target="#verOutros">
                                        Ver outros documentos
                                    </button>
        
                                    @auth
                                        @if (Auth::user()->tipo === 'revisor')
                                            <a href="{{ route('painel.avaliacao.avaliacao_revisor', $artigo->id) }}" class="btn text-white mt-auto" style="background-color:#011835;">
                                                Revisar artigo
                                            </a>
                                        @endif
                                    @endauth

                                    @auth
                                        @if (Auth::user()->tipo === 'revisor_externo')
                                            <a href="{{ route('painel.avaliacao.avaliacao_revisorexterno', $artigo->id) }}" class="btn text-white mt-auto" style="background-color:#011835;">
                                                Revisar artigo
                                            </a>
                                        @endif
                                    @endauth

                                    @auth
                                        @if (Auth::user()->tipo === 'editor_chefe' && $artigo->status === 'editado')
                                            <form action="{{ route('artigos.publicar', $artigo->id) }}" method="POST" class="mt-auto"
                                                onsubmit="return confirm('Publicar este artigo? Esta ação enviará email aos autores e fixa a data de publicação.');">
                                                @csrf
                                                <button type="submit" class="btn w-100 text-white" style="background-color:#198754;">
                                                    <i class="fas fa-globe me-1"></i> Publicar artigo
                                                </button>
                                            </form>
                                        @endif
                                    @endauth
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
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body">
                    <iframe src="{{ asset('storage/' . $artigo->manuscrito) }}" width="100%" height="600px"></iframe>
                </div>
            </div>
        
            <!-- Offcanvas Carta -->
            <div class="offcanvas offcanvas-end w-75" tabindex="-1" id="verCarta">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Carta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body">
                    <iframe src="{{ asset('storage/' . $artigo->carta) }}" width="100%" height="600px"></iframe>
                </div>
            </div>
        
            <!-- Offcanvas Outros -->
            <div class="offcanvas offcanvas-end w-75" tabindex="-1" id="verOutros">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Outros Documentos</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body">
                    <iframe src="{{ asset('storage/' . $artigo->outros) }}" width="100%" height="600px"></iframe>
                </div>
            </div>
        </main>
    </div>
@endsection
