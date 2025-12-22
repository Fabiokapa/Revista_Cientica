<!-- Adicione no <head> -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #011835">
    <div class="container-fluid">
        <!-- Logo -->
        <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0">
            <div class="logo-img">
                <img src="/assets/img/LogoApp.png" alt="">
            </div>
        </a>
          
        <!-- Toggler único -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Collapse -->
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{route('painel.painel_autor.dashboard')}}">Painel de autor</a>
                </li>

                <!-- Submissão -->
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('painel.painel_autor.submissao') }}">Submeter</a>
                </li>

                <!-- Revisores Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" id="revisoresDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Submissões
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="revisoresDropdown">
                        <li><a class="dropdown-item" href="{{ route('painel.painel_autor.minhas_submicoes') }}">Todos</a></li>
                        <li><a class="dropdown-item" href="{{ route('painel.painel_autor.submissao_aprovadas') }}">Aprovadas</a></li>
                        <li><a class="dropdown-item" href="{{ route('painel.painel_autor.submissao_revisao') }}">Revisão</a></li>
                        <li><a class="dropdown-item" href="{{ route('painel.painel_autor.submissao_rejeitados') }}">Rejeitados</a></li>
                    </ul>
                </li>
            </ul>

            <!-- Ícone de Notificações -->
            <div class="nav-item dropdown me-3">
                <a href="#" class="nav-link position-relative p-2" id="notificacoesDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell-fill" style="font-size: 1.5rem; color: #ffbb70;"></i>
                    @if(Auth::user()->unreadNotifications->count() > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ Auth::user()->unreadNotifications->count() }}
                        </span>
                    @endif
                </a>
                <div class="dropdown-menu dropdown-menu-end p-0" aria-labelledby="notificacoesDropdown" style="width: 300px;">
                    <div class="card mb-0">
                        <div class="card-header" style="background-color: #011835; color: white;">
                            Notificações
                        </div>
                        <div class="list-group list-group-flush" style="max-height: 250px; overflow-y: auto;">
                            @forelse(Auth::user()->unreadNotifications as $notificacao)
                                <a href="{{ route('notificacoes.ler', $notificacao->id) }}" class="list-group-item list-group-item-action">
                                    {{ $notificacao->data['titulo'] }}
                                    <small class="d-block text-muted">{{ $notificacao->created_at->diffForHumans() }}</small>
                                </a>
                            @empty
                                <div class="list-group-item text-center text-muted">
                                    Sem notificações
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Perfil do usuário -->
            <div class="dropdown text-end">
                <a href="#" class="d-block text-decoration-none dropdown-toggle" style="color: #ffbb70" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    {{ Auth::guard('autor')->user()->nome }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end text-small" aria-labelledby="userDropdown">
                    <li><a href="{{ route('painel.painel_autor.perfil', Auth::guard('autor')->user()->id) }}" class="dropdown-item">Perfil</a></li>
                    <li>
                        <form method="POST" action="{{ route('autor.logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">Terminar sessão</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
