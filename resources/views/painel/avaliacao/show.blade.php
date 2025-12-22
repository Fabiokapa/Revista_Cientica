@extends('layouts.app_admin')
@section('admin_edicoes')
        <!-- Sidebar -->
        <div class="sidebar d-flex flex-column">
            <!-- Sidebar Header -->
            <div class="sidebar-header">
                <a href="{{ route('painel.admin.dashboard') }}" class="d-flex align-items-center text-decoration-none">
                    <img src="/assets/img/LogoApp.png" alt="Logo do Sistema" class="sidebar-logo me-2">
                </a>
            </div>
            
            <!-- Sidebar Navigation -->
            <div class="sidebar-nav flex-grow-1">
                <ul class="nav flex-column">
                    <!-- Dashboard -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('painel.admin.dashboard') }}">
                            <i class="bi bi-speedometer2"></i>
                            Dashboard
                        </a>
                    </li>
                    
                    <!-- Revista -->
                    <li class="nav-item">
                        <a class="nav-link accordion-toggle" data-bs-toggle="collapse" href="#revistaMenu" role="button" 
                            aria-expanded="false" aria-controls="revistaMenu">
                            <i class="bi bi-journal-text"></i>
                            Revista
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>
                        <div class="collapse nav-collapse" id="revistaMenu" data-bs-parent=".sidebar-nav">
                            <a class="nav-link" href="{{ route('painel.revista.index') }}">
                                <i class="bi bi-list-ul"></i>
                                Revista
                            </a>
                            <a class="nav-link active" href="{{ route('painel.revista.form') }}">
                                <i class="bi bi-gear"></i>
                                Configuração
                            </a>
                        </div>
                    </li>
                    
                    <!-- Autores -->
                    <li class="nav-item">
                        <a class="nav-link accordion-toggle" data-bs-toggle="collapse" href="#autoresMenu" role="button" 
                            aria-expanded="false" aria-controls="autoresMenu">
                            <i class="bi bi-people"></i>
                            Autores
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>
                        <div class="collapse nav-collapse" id="autoresMenu" data-bs-parent=".sidebar-nav">
                            <a class="nav-link" href="{{ route('painel.autor.index') }}">
                                <i class="bi bi-list-ul"></i>
                                Todos os autores
                            </a>
                            <a class="nav-link" href="{{ route('painel.autor.create') }}">
                                <i class="bi bi-person-plus"></i>
                                Novo autor
                            </a>
                        </div>
                    </li>
                    
                    <!-- Artigos -->
                    <li class="nav-item">
                        <a class="nav-link accordion-toggle" data-bs-toggle="collapse" href="#artigosMenu" role="button" 
                            aria-expanded="false" aria-controls="artigosMenu">
                            <i class="bi bi-file-earmark-text"></i>
                            Artigos
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>
                        <div class="collapse nav-collapse" id="artigosMenu" data-bs-parent=".sidebar-nav">
                            <a class="nav-link" href="{{ route('artigos.index') }}">
                                <i class="bi bi-list-ul"></i>
                                Todos artigos
                            </a>
                            <a class="nav-link" href="#">
                                <i class="bi bi-plus-circle"></i>
                                Novo artigo
                            </a>
                            <a class="nav-link" href="#">
                                <i class="bi bi-check-circle"></i>
                                Artigos avaliados
                            </a>
                        </div>
                    </li>
                    
                    <!-- Edições -->
                    <li class="nav-item">
                        <a class="nav-link accordion-toggle" data-bs-toggle="collapse" href="#edicoesMenu" role="button" 
                            aria-expanded="false" aria-controls="edicoesMenu">
                            <i class="bi bi-collection"></i>
                            Edições
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>
                        <div class="collapse nav-collapse" id="edicoesMenu" data-bs-parent=".sidebar-nav">
                            <a class="nav-link" href="{{ route('edicoes.index') }}">
                                <i class="bi bi-list-ul"></i>
                                Todas as edições
                            </a>
                            <a class="nav-link" href="{{ route('edicoes.create') }}">
                                <i class="bi bi-plus-circle"></i>
                                Nova edição
                            </a>
                        </div>
                    </li>
                    
                    <!-- Usuários -->
                    <li class="nav-item">
                        <a class="nav-link accordion-toggle" data-bs-toggle="collapse" href="#usuariosMenu" role="button" 
                            aria-expanded="false" aria-controls="usuariosMenu">
                            <i class="bi bi-person-badge"></i>
                            Usuários
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>
                        <div class="collapse nav-collapse" id="usuariosMenu" data-bs-parent=".sidebar-nav">
                            <a class="nav-link" href="{{ route('painel.usuario.index') }}">
                                <i class="bi bi-list-ul"></i>
                                Todos os utilizadores
                            </a>
                            <a class="nav-link" href="{{ route('painel.usuario.create') }}">
                                <i class="bi bi-person-plus"></i>
                                Novo utilizador
                            </a>
                        </div>
                    </li>
                    
                    <!-- Convidados -->
                    <li class="nav-item">
                        <a class="nav-link accordion-toggle" data-bs-toggle="collapse" href="#convidadosMenu" role="button" 
                            aria-expanded="false" aria-controls="convidadosMenu">
                            <i class="bi bi-person-check"></i>
                            Convidados
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>
                        <div class="collapse nav-collapse" id="convidadosMenu" data-bs-parent=".sidebar-nav">
                            <a class="nav-link" href="{{ route('painel.usuario.index') }}">
                                <i class="bi bi-list-ul"></i>
                                Todos os convidados
                            </a>
                            <a class="nav-link" href="{{ route('painel.usuario.create') }}">
                                <i class="bi bi-person-plus"></i>
                                Novo convidado
                            </a>
                        </div>
                    </li>
                    
                    <!-- Avaliações (Condicional) -->
                    @auth
                        @if (Auth::user()->tipo === 'editor_chefe' || Auth::user()->tipo === 'editor')
                            <li class="nav-item">
                                <a class="nav-link accordion-toggle" data-bs-toggle="collapse" href="#avaliacoesMenu" role="button" 
                                    aria-expanded="false" aria-controls="avaliacoesMenu">
                                    <i class="bi bi-clipboard-check"></i>
                                    Avaliações
                                    <i class="bi bi-chevron-down ms-auto"></i>
                                </a>
                                <div class="collapse nav-collapse" id="avaliacoesMenu" data-bs-parent=".sidebar-nav">
                                    <a class="nav-link" href="{{ route('painel.avaliacao.index') }}">
                                        <i class="bi bi-list-ul"></i>
                                        Todas as avaliações
                                    </a>
                                    <a class="nav-link" href="{{ route('painel.avaliacao.artigos_avaliacao') }}">
                                        <i class="bi bi-clock-history"></i>
                                        Em avaliação
                                    </a>
                                    <a class="nav-link" href="{{ route('painel.usuario.create') }}">
                                        <i class="bi bi-check-circle"></i>
                                        Avaliado
                                    </a>
                                </div>
                            </li>
                        @endif
                    @endauth
                </ul>
            </div>
            
            <!-- Sidebar Footer -->
            <div class="sidebar-footer">
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="d-flex flex-column">
                            <strong>{{ Auth::user()->name }}</strong>
                            <small class="text-muted">{{ Auth::user()->tipo }}</small>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Perfil</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Configurações</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-box-arrow-right me-2"></i>Terminar sessão
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    
        <!-- Main Content -->
        <div class="main-content">
            <!-- Topbar -->
            <nav class="topbar navbar navbar-expand">
                <div class="container-fluid">
                    <!-- Mobile Toggle -->
                    <button class="btn topbar-toggle d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar">
                        <i class="bi bi-list"></i>
                    </button>
                    
                    <!-- Spacer for alignment -->
                    <div class="d-none d-lg-block"></div>
                    
                    <div>
                        <h3 style="color:#ffbb70;">Painel de controle</h3>
                    </div>
    
                    <!-- Right Navigation -->
                    <div class="d-flex align-items-center">
                        <!-- Notifications -->
                        <div class="dropdown me-3">
                            <a href="#" class="text-light position-relative" id="notificacoesDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-bell-fill notification-bell {{ Auth::user()->unreadNotifications->count() > 0 ? 'pulse' : '' }}"></i>
                                @if(Auth::user()->unreadNotifications->count() > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notification-badge">
                                        {{ Auth::user()->unreadNotifications->count() }}
                                    </span>
                                @endif
                            </a>
                            <div class="dropdown-menu dropdown-menu-end p-0 notification-card" aria-labelledby="notificacoesDropdown">
                                <div class="card border-0">
                                    <div class="card-header d-flex justify-content-between align-items-center" style="background-color: var(--primary-color); color: white;">
                                        <span>Notificações</span>
                                        @if(Auth::user()->unreadNotifications->count() > 0)
                                            <a href="#" class="btn btn-sm btn-outline-light">Marcar todas como lidas</a>
                                        @endif
                                    </div>
                                    <div class="list-group list-group-flush" style="max-height: 300px; overflow-y: auto;">
                                        @forelse(Auth::user()->unreadNotifications->take(5) as $notificacao)
                                            <a href="{{ route('notificacoes.ler', $notificacao->id) }}" class="list-group-item list-group-item-action notification-item unread">
                                                <div class="d-flex w-100 justify-content-between">
                                                    <h6 class="mb-1">{{ $notificacao->data['titulo'] }}</h6>
                                                    <small>{{ $notificacao->created_at->diffForHumans() }}</small>
                                                </div>
                                                <p class="mb-1 text-truncate">{{ $notificacao->data['mensagem'] ?? 'Nova notificação' }}</p>
                                            </a>
                                        @empty
                                            <div class="list-group-item text-center text-muted">
                                                <i class="bi bi-bell-slash" style="font-size: 2rem;"></i>
                                                <p class="mt-2 mb-0">Sem notificações</p>
                                            </div>
                                        @endforelse
                                    </div>
                                    <div class="card-footer text-center">
                                        <a href="#" class="text-decoration-none">Ver todas as notificações</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
    
            <!-- Content Area -->
            <main class="content-area">   
                <div class="container">

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 style="color: #011835">Dados do Artigo</h2>
                        <a href="{{ route('artigos.show', $artigo->id) }}" class="btn text-white" style="background-color:#ffbb70;">
                            voltar
                        </a>
                    </div>
        
                    <div class="row g-4">
                        <!-- Lado esquerdo: dados do artigo -->
                        <div class="col-md-6">
                            <div class="card p-4 shadow-sm">
                                <h4 class="mb-3"><i class="fas fa-file-alt me-2"></i>Detalhes do artigo</h4>
                                <p><strong>Título: </strong>{{$artigo->titulo}}</p>
                                <p><strong>Autor:</strong> {{$artigo->autor_nome}}</p>
                                <p><strong>Data de Submissão:</strong> 15-07-2025</p>
                                <p><strong>Resumo: </strong>{{$artigo->resumo}}</p>
                            </div>
                        </div>

                        <!-- Lado direito: formulário de avaliação -->
                        <div class="col-md-6">
                            <div class="card p-4 shadow-sm">
                                <h4 class="mb-3"><i class="fas fa-check-circle me-2"></i>Avaliação editor</h4>
                                <form action="{{ route('avaliacoes.store') }}" method="POST" id="formAvaliacao">
                                    @csrf
                                
                                    <input type="hidden" name="artigo_id" value="{{ $artigo->id }}">
                                    <input type="hidden" name="revisor_id" value="{{ auth()->id() }}">
                                    <input type="hidden" name="data_avaliacao" value="{{ now()->format('Y-m-d') }}">
                                    <input type="hidden" name="status" value="revisao">
                                
                                    <div class="mb-3">
                                        <label for="nota_final" class="form-label">Nota Final (0 a 10)</label>
                                        <input type="number" class="form-control" id="nota_final" name="nota_final" min="0" max="10" required value="{{ old('nota_final') }}">
                                    </div>
                                
                                    <div class="mb-3">
                                        <label for="comentarios" class="form-label">Comentário</label>
                                        <textarea class="form-control" id="comentarios" name="comentarios" rows="4" required></textarea>
                                    </div>
                                
                                    <div class="mb-3">
                                        <label for="criterio_originalidade" class="form-label">Originalidade (1 a 5)</label>
                                        <input type="number" class="form-control" id="criterio_originalidade" name="criterio_originalidade" min="1" max="5" required>
                                    </div>
                                
                                    <div class="mb-3">
                                        <label for="criterio_relevancia" class="form-label">Relevância (1 a 5)</label>
                                        <input type="number" class="form-control" id="criterio_relevancia" name="criterio_relevancia" min="1" max="5" required>
                                    </div>
                                
                                    <div class="mb-3">
                                        <label for="criterio_clareza" class="form-label">Clareza (1 a 5)</label>
                                        <input type="number" class="form-control" id="criterio_clareza" name="criterio_clareza" min="1" max="5" required>
                                    </div>
                                
                                    <div class="mb-3">
                                        <label for="veredito_revisor" class="form-label">Decisão</label>
                                        <select class="form-select" id="veredito_revisor" name="veredito_revisor" required>
                                            <option value="">-- Selecione --</option>
                                            <option value="aprovado">Aprovar</option>
                                            <option value="revisão">Solicitar Revisão</option>
                                            <option value="rejeitado">Rejeitar</option>
                                        </select>
                                    </div>
                                
                                    <button type="submit" class="btn btn-success w-100">Enviar Avaliação</button>
                                </form>                                                                
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
@endsection