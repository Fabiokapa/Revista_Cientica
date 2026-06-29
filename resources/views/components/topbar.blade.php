@php $autorAtual = Auth::guard('autor')->user(); @endphp

<nav class="topbar navbar p-0">
    <div class="container-fluid px-4 h-100">

        <!-- Mobile toggle -->
        <button class="topbar-icon-btn topbar-toggle d-lg-none me-2" type="button"
                data-bs-toggle="collapse" data-bs-target="#sidebar">
            <i class="bi bi-list fs-5"></i>
        </button>

        <div class="flex-grow-1"></div>

        @if($autorAtual)
        <div class="d-flex align-items-center gap-2">

            <!-- Notificações -->
            <div class="dropdown">
                <button class="topbar-icon-btn position-relative" id="notifDropdown"
                        data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell{{ $autorAtual->unreadNotifications->count() > 0 ? '-fill' : '' }}"></i>
                    @if($autorAtual->unreadNotifications->count() > 0)
                        <span class="topbar-badge">{{ $autorAtual->unreadNotifications->count() }}</span>
                    @endif
                </button>

                <div class="dropdown-menu dropdown-menu-end p-0 notification-card border-0 shadow"
                     aria-labelledby="notifDropdown">
                    <div class="card border-0">
                        <div class="card-header d-flex justify-content-between align-items-center card-header-dark"
                             style="border-radius:8px 8px 0 0;">
                            <span class="fw-semibold">
                                <i class="bi bi-bell me-2"></i>Notificações
                            </span>
                            @if($autorAtual->unreadNotifications->count() > 0)
                                <form action="{{ route('autor.notificacoes.lerTodas') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-light py-0 px-2" style="font-size:.75rem;">
                                        Marcar lidas
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="list-group list-group-flush" style="max-height:300px;overflow-y:auto;">
                            @forelse($autorAtual->unreadNotifications->take(5) as $notificacao)
                                <a href="{{ route('autor.notificacoes.ler', $notificacao->id) }}"
                                   class="list-group-item list-group-item-action notification-item unread px-3 py-3">
                                    <div class="d-flex w-100 justify-content-between mb-1">
                                        <span class="fw-semibold" style="font-size:.875rem;">{{ $notificacao->data['titulo'] ?? 'Notificação' }}</span>
                                        <small class="text-muted ms-2 text-nowrap">{{ $notificacao->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-0 text-muted text-truncate" style="font-size:.8rem;">
                                        {{ $notificacao->data['mensagem'] ?? '' }}
                                    </p>
                                </a>
                            @empty
                                <div class="list-group-item text-center text-muted py-4">
                                    <i class="bi bi-bell-slash" style="font-size:2rem;opacity:.4;"></i>
                                    <p class="mt-2 mb-0 small">Sem notificações</p>
                                </div>
                            @endforelse
                        </div>

                        <div class="card-footer text-center py-2" style="border-radius:0 0 8px 8px;">
                            <a href="{{ route('autor.notificacoes.todas') }}" class="text-decoration-none small">
                                Ver todas as notificações
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <div class="topbar-divider"></div>

            <!-- Utilizador autor -->
            <div class="dropdown">
                <a href="#" class="topbar-user-btn text-decoration-none" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="topbar-user-avatar" style="background:#1a6b4a;color:#a8e6c8;">
                        {{ strtoupper(substr($autorAtual->nome, 0, 1)) }}
                    </div>
                    <div class="d-none d-md-flex flex-column">
                        <span class="topbar-username">{{ $autorAtual->nome }}</span>
                        <span class="topbar-role">Autor</span>
                    </div>
                    <i class="bi bi-chevron-down topbar-chevron d-none d-md-block"></i>
                </a>

                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm topbar-user-menu">
                    <li class="px-3 py-2 border-bottom">
                        <div class="fw-semibold" style="font-size:.875rem;color:#011835;">{{ $autorAtual->nome }}</div>
                        <div class="text-muted" style="font-size:.78rem;">{{ $autorAtual->email }}</div>
                    </li>
                    <li>
                        <a href="{{ route('painel.painel_autor.perfil', $autorAtual->id) }}"
                           class="dropdown-item py-2">
                            <i class="bi bi-person me-2"></i>O meu perfil
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <form method="POST" action="{{ route('autor.logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger py-2">
                                <i class="bi bi-box-arrow-right me-2"></i>Terminar sessão
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

        </div>
        @endif
    </div>
</nav>
