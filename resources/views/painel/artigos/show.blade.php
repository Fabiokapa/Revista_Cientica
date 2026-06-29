@extends('layouts.app_admin')
@section('admin_detalhes_artigo')

    <!-- Sidebar -->
    @include('components.sidebar')
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        @include('components.topbar_app')

        <!-- Content Area -->
        <main class="content-area">
            @include('components.alert')
            <section>
                <div class="container">
                    <!-- Page Header -->
                    <div class="page-header-row">
                        <div>
                            <h2 class="page-title">Dados do artigo</h2>
                            <p class="page-subtitle">Visualize e gerencie os dados do artigo</p>
                        </div>
                        <a href="{{ route('artigos.index') }}" class="btn-custom">
                            <i class="bi bi-arrow-left"></i> Voltar
                        </a>
                    </div>

                    <div class="card shadow-sm rounded-3 border-0">
                        <div class="card-body p-0">
                            <div class="row g-0">
                                <!-- Coluna Esquerda: Dados -->
                                <div class="col-md-8 border-end p-4 p-md-5">
                                    <h3 class="fw-bold text-dark mb-1 text-uppercase fs-5">{{ $artigo->titulo }}</h3>
                                    <hr class="mb-4">

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <span class="info-label">Autor</span>
                                            <span class="info-value">{{ $artigo->autor->nome ?? 'N/A' }}</span>
                                        </div>
                                        <div class="col-md-6">
                                            <span class="info-label">Email do Autor</span>
                                            <span class="info-value">{{ $artigo->autor_email }}</span>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <span class="info-label">Área</span>
                                            <span class="info-value">{{ $artigo->area }}</span>
                                        </div>
                                        <div class="col-md-6">
                                            <span class="info-label">Status</span>
                                            <div class="info-value">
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
                                    </div>

                                    <div class="mb-3">
                                        <span class="info-label">Resumo</span>
                                        <p class="text-muted mt-1">{{ $artigo->resumo }}</p>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <span class="info-label">Originalidade</span>
                                            <span class="info-value">
                                                @if($artigo->originalidade == 1) Sim
                                                @elseif($artigo->originalidade == 0) Não
                                                @else Não disponível
                                                @endif
                                            </span>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <span class="info-label">Coautores</span>
                                        @if($coautores->isEmpty())
                                            <p class="text-muted small mb-0">Nenhum</p>
                                        @else
                                            <ul class="list-unstyled mb-0 mt-1">
                                                @foreach($coautores as $coautor)
                                                    <li class="mb-1">
                                                        {{ $coautor->ordem }}. <strong>{{ $coautor->nome }}</strong>
                                                        <span class="text-muted">&lt;{{ $coautor->email }}&gt;</span>
                                                        @if($coautor->orcid) · ORCID <code>{{ $coautor->orcid }}</code> @endif
                                                        @if($coautor->instituicao) · {{ $coautor->instituicao }} @endif
                                                        @if($coautor->autor_correspondente)
                                                            <span class="badge bg-info text-dark">Correspondente</span>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>

                                    {{-- Revisores e editor --}}
                                    <div class="row mb-3">
                                        @auth
                                            @if(in_array(Auth::user()->tipo, ['editor_chefe', 'editor', 'revisor']))
                                                <div class="col-md-6">
                                                    <span class="info-label">Revisores internos</span>
                                                    @if($revisores_internos->isEmpty())
                                                        <p class="text-muted small mb-0">Nenhum</p>
                                                    @else
                                                        <ul class="list-unstyled small mb-0 mt-1">
                                                            @foreach($revisores_internos as $r)
                                                                <li>{{ $r->name }}
                                                                    @if($r->pivot->aceitou_revisao === null)
                                                                        <span class="badge bg-warning text-dark">Aguarda</span>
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
                                                    <span class="info-label">Revisores externos</span>
                                                    @if($revisores_externos->isEmpty())
                                                        <p class="text-muted small mb-0">Nenhum</p>
                                                    @else
                                                        <ul class="list-unstyled small mb-0 mt-1">
                                                            @foreach($revisores_externos as $r)
                                                                <li>{{ $r->name }}
                                                                    @if($r->pivot->aceitou_revisao === null)
                                                                        <span class="badge bg-warning text-dark">Aguarda</span>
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
                                                    <span class="info-label">Editor</span>
                                                    <span class="info-value">{{ $editor_cientifico->name ?? 'Nenhum' }}</span>
                                                </div>
                                            @endif
                                        @endauth
                                        <div class="col-md-6">
                                            <span class="info-label">Data de Submissão</span>
                                            <span class="info-value">{{ $artigo->data_submissao ?? 'N/A' }}</span>
                                        </div>
                                    </div>

                                    {{-- Métricas --}}
                                    <div class="row g-3 mt-2 pt-3 border-top">
                                        <div class="col-12">
                                            <h6 class="text-uppercase text-muted mb-2" style="font-size:0.72rem;letter-spacing:.07em;">Métricas</h6>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="metric-card">
                                                <div class="metric-label">Acessos</div>
                                                <div class="metric-value">{{ number_format($artigo->acessos ?? 0, 0, ',', '.') }}</div>
                                                <div class="metric-note">Automático</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="metric-card">
                                                <div class="metric-label">Downloads</div>
                                                <div class="metric-value">{{ number_format($artigo->downloads ?? 0, 0, ',', '.') }}</div>
                                                <div class="metric-note">Automático</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="metric-card">
                                                <div class="metric-label">Citações</div>
                                                @auth
                                                    @if (Auth::user()->tipo === 'editor_chefe')
                                                        <form method="POST" action="{{ route('artigos.citacoes.update', $artigo->id) }}" class="d-flex gap-2 align-items-center mt-1">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="number" name="citacoes" min="0" step="1"
                                                                   value="{{ old('citacoes', $artigo->citacoes ?? 0) }}"
                                                                   class="form-control form-control-sm @error('citacoes') is-invalid @enderror"
                                                                   style="max-width:100px;" required>
                                                            <button type="submit" class="btn-custom btn-sm">
                                                                <i class="bi bi-check2"></i>
                                                            </button>
                                                        </form>
                                                        @error('citacoes')
                                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                                        @enderror
                                                        <div class="metric-note">Editável</div>
                                                    @else
                                                        <div class="metric-value">{{ number_format($artigo->citacoes ?? 0, 0, ',', '.') }}</div>
                                                        <div class="metric-note">Manual</div>
                                                    @endif
                                                @endauth
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Coluna Direita: Documentos e Ações -->
                                <div class="col-md-4 d-flex flex-column gap-3 p-4 p-md-5">
                                    <p class="text-muted small text-uppercase fw-semibold mb-1" style="letter-spacing:.06em;">Documentos</p>

                                    <button class="btn-custom w-100 justify-content-center" data-bs-toggle="offcanvas" data-bs-target="#verManuscrito">
                                        <i class="bi bi-file-earmark-text"></i> Ver manuscrito
                                    </button>
                                    @if($artigo->carta)
                                    <button class="btn-custom w-100 justify-content-center" data-bs-toggle="offcanvas" data-bs-target="#verCarta">
                                        <i class="bi bi-envelope-paper"></i> Ver carta
                                    </button>
                                    @endif
                                    @if(is_array($artigo->outros) && count($artigo->outros) > 0)
                                    <button class="btn-custom w-100 justify-content-center" data-bs-toggle="offcanvas" data-bs-target="#verOutros">
                                        <i class="bi bi-folder2-open"></i> Ver outros documentos
                                    </button>
                                    @endif

                                    @auth
                                        @if (Auth::user()->tipo === 'revisor')
                                            <a href="{{ route('painel.avaliacao.avaliacao_revisor', $artigo->id) }}" class="btn-custom w-100 justify-content-center mt-auto">
                                                <i class="bi bi-clipboard-check"></i> Revisar artigo
                                            </a>
                                        @endif
                                    @endauth

                                    @auth
                                        @if (Auth::user()->tipo === 'revisor_externo')
                                            <a href="{{ route('painel.avaliacao.avaliacao_revisorexterno', $artigo->id) }}" class="btn-custom w-100 justify-content-center mt-auto">
                                                <i class="bi bi-clipboard-check"></i> Revisar artigo
                                            </a>
                                        @endif
                                    @endauth

                                    @auth
                                        @if (Auth::user()->tipo === 'editor_chefe' && in_array($artigo->status, ['editado', 'Aceito']))
                                            <form action="{{ route('artigos.publicar', $artigo->id) }}" method="POST" class="mt-auto"
                                                onsubmit="return confirm('Publicar este artigo? Esta ação enviará email aos autores e fixa a data de publicação.');">
                                                @csrf
                                                <button type="submit" class="btn w-100 btn-success text-white">
                                                    <i class="bi bi-globe me-1"></i> Publicar artigo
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
                <div class="offcanvas-header card-header-dark">
                    <h5 class="offcanvas-title">Manuscrito</h5>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('artigos.pdf', [$artigo->id, 'manuscrito']) }}" target="_blank"
                           class="btn btn-sm btn-outline-light" title="Abrir em nova aba">
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                        <a href="{{ route('artigos.pdf', [$artigo->id, 'manuscrito']) }}" download
                           class="btn btn-sm btn-outline-light" title="Descarregar">
                            <i class="bi bi-download"></i>
                        </a>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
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
                <div class="offcanvas-header card-header-dark">
                    <h5 class="offcanvas-title">Carta de Apresentação</h5>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('artigos.pdf', [$artigo->id, 'carta']) }}" target="_blank"
                           class="btn btn-sm btn-outline-light" title="Abrir em nova aba">
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                        <a href="{{ route('artigos.pdf', [$artigo->id, 'carta']) }}" download
                           class="btn btn-sm btn-outline-light" title="Descarregar">
                            <i class="bi bi-download"></i>
                        </a>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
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
            <div class="offcanvas offcanvas-end w-75" tabindex="-1" id="verOutros">
                <div class="offcanvas-header card-header-dark">
                    <h5 class="offcanvas-title">Outros Documentos</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body p-2">
                    @php $outros = $artigo->outros ?? []; @endphp
                    @if(empty($outros))
                        <p class="text-muted p-3">Nenhum documento adicional submetido.</p>
                    @else
                        @foreach($outros as $index => $caminho)
                            <p class="px-3 pt-3 mb-1 fw-semibold text-muted" style="font-size:.85rem;">
                                Documento {{ $index + 1 }}
                            </p>
                            <iframe src="{{ asset('storage/' . $caminho) }}"
                                    width="100%"
                                    style="min-height:500px;border:0;border-bottom:1px solid #dee2e6;">
                            </iframe>
                        @endforeach
                    @endif
                </div>
            </div>
        </main>
    </div>
@endsection
