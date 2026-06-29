<nav class="topbar navbar p-0">
    <div class="container-fluid px-4 h-100">

        <!-- Mobile toggle -->
        <button class="topbar-icon-btn topbar-toggle d-lg-none me-2" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar">
            <i class="bi bi-list fs-5"></i>
        </button>

        <div class="flex-grow-1"></div>

        @auth
        <div class="d-flex align-items-center gap-2">

            <!-- Notifications -->
            <div class="dropdown">
                <button class="topbar-icon-btn position-relative" id="notificacoesDropdown"
                        data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell{{ Auth::user()->unreadNotifications->count() > 0 ? '-fill' : '' }}"></i>
                    @if(Auth::user()->unreadNotifications->count() > 0)
                        <span class="topbar-badge">{{ Auth::user()->unreadNotifications->count() }}</span>
                    @endif
                </button>

                <div class="dropdown-menu dropdown-menu-end p-0 notification-card border-0 shadow"
                     aria-labelledby="notificacoesDropdown">
                    <div class="card border-0">
                        <div class="card-header d-flex justify-content-between align-items-center"
                             style="background:#011835;color:#fff;border-radius:8px 8px 0 0;">
                            <span class="fw-semibold">
                                <i class="bi bi-bell me-2"></i>Notificações
                            </span>
                            @if(Auth::user()->unreadNotifications->count() > 0)
                                <form action="{{ route('notificacoes.lerTodas') }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-light py-0 px-2" style="font-size:.75rem;">
                                        Marcar lidas
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="list-group list-group-flush" style="max-height:300px;overflow-y:auto;border-radius:0 0 8px 8px;">
                            @forelse(Auth::user()->unreadNotifications->take(5) as $notificacao)
                                <a href="#" class="list-group-item list-group-item-action notification-item unread px-3 py-3">
                                    <div class="d-flex w-100 justify-content-between mb-1">
                                        <span class="fw-semibold" style="font-size:.875rem;">{{ $notificacao->data['titulo'] }}</span>
                                        <small class="text-muted ms-2 text-nowrap">{{ $notificacao->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-0 text-muted text-truncate" style="font-size:.8rem;">
                                        {{ $notificacao->data['mensagem'] ?? 'Nova notificação' }}
                                    </p>
                                </a>
                            @empty
                                <div class="list-group-item text-center text-muted py-4">
                                    <i class="bi bi-bell-slash" style="font-size:2rem;opacity:.4;"></i>
                                    <p class="mt-2 mb-0 small">Sem notificações</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <div class="topbar-divider"></div>

            <!-- User -->
            <div class="dropdown">
                <a href="#" class="topbar-user-btn text-decoration-none" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="topbar-user-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="d-none d-md-flex flex-column">
                        <span class="topbar-username">{{ Auth::user()->name }}</span>
                        <span class="topbar-role">{{ ucfirst(str_replace('_', ' ', Auth::user()->tipo)) }}</span>
                    </div>
                    <i class="bi bi-chevron-down topbar-chevron d-none d-md-block"></i>
                </a>

                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm topbar-user-menu">
                    <li class="px-3 py-2 border-bottom">
                        <div class="fw-semibold" style="font-size:.875rem;color:#011835;">{{ Auth::user()->name }}</div>
                        <div class="text-muted" style="font-size:.78rem;">{{ Auth::user()->email }}</div>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger py-2">
                                <i class="bi bi-box-arrow-right me-2"></i>Terminar sessão
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

        </div>
        @endauth
    </div>
</nav>
