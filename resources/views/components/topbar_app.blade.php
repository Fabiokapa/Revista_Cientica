<nav class="topbar navbar navbar-expand p-3" style="background-color: #fff">
    <div class="container-fluid">
        <!-- Mobile Toggle -->
        <button class="btn topbar-toggle d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar">
            <i class="bi bi-list text-dark fs-5"></i>
        </button>
        
        <!-- Spacer for alignment -->
        <div class="d-none d-lg-block"></div>

        <!-- Right Navigation -->
        <div class="d-flex align-items-center">
            <!-- Notifications -->
            <div class="dropdown me-3">
                <a href="#" class="text-light position-relative" id="notificacoesDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell-fill notification-bell{{ Auth::user()->unreadNotifications->count()> 0 ? 'pulse' : '' }}" style="color: #ffbb70;"></i>
                    @if(Auth::user()->unreadNotifications->count() > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notification-badge">
                            {{ Auth::user()->unreadNotifications->count() }}
                        </span>
                    @endif
                </a>

                <div class="dropdown-menu dropdown-menu-end p-0 notification-card" aria-labelledby="notificacoesDropdown">
                    <div class="card border-0">
                        <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #011835; color: #fff;">
                            <span>Notificações</span>
                                @if(Auth::user()->unreadNotifications->count() > 0)
                                    <form action="{{ route('notificacoes.lerTodas') }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-light">
                                            Marcar todas como lidas
                                        </button>
                                    </form>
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