<div class="sidebar d-flex flex-column">

    <!-- Sidebar Header -->
    <div class="sidebar-header d-flex align-items-center justify-content-center py-3">
        <a href="{{ route('painel.painel_autor.dashboard') }}" class="text-decoration-none">
            <img src="/assets/img/logo_VA.png" alt="Logo do Sistema" class="sidebar-logo">
        </a>
    </div>

    <!-- Sidebar Navigation -->
    <div class="sidebar-nav flex-grow-1">
        <ul class="nav flex-column">

            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('painel.painel_autor.dashboard') ? 'active' : '' }}"
                   href="{{ route('painel.painel_autor.dashboard') }}">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Painel do Autor
                </a>
            </li>

            <!-- Submeter artigo -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('painel.painel_autor.submissao') ? 'active' : '' }}"
                   href="{{ route('painel.painel_autor.submissao') }}">
                    <i class="bi bi-upload me-2"></i>
                    Submeter Artigo
                </a>
            </li>

            <!-- Submissões -->
            <li class="nav-item">
                <a class="nav-link accordion-toggle 
                    {{ request()->routeIs('painel.painel_autor.submissao*') ? '' : 'collapsed' }}"
                   data-bs-toggle="collapse"
                   href="#submissoesMenu"
                   aria-expanded="{{ request()->routeIs('painel.painel_autor.submissao*') ? 'true' : 'false' }}">
                    <i class="bi bi-journal-text me-2"></i>
                    Submissões
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>

                <div class="collapse 
                    {{ request()->routeIs('painel.painel_autor.submissao*') ? 'show' : '' }}"
                     id="submissoesMenu">

                    <a class="nav-link {{ request()->routeIs('painel.painel_autor.minhas_submicoes') ? 'active' : '' }}"
                       href="{{ route('painel.painel_autor.minhas_submicoes') }}">
                        <i class="bi bi-list-ul me-2"></i>
                        Todas
                    </a>

                    <a class="nav-link {{ request()->routeIs('painel.painel_autor.submissao_aprovadas') ? 'active' : '' }}"
                       href="{{ route('painel.painel_autor.submissao_aprovadas') }}">
                        <i class="bi bi-check-circle me-2"></i>
                        Aprovadas
                    </a>

                    <a class="nav-link {{ request()->routeIs('painel.painel_autor.submissao_revisao') ? 'active' : '' }}"
                       href="{{ route('painel.painel_autor.submissao_revisao') }}">
                        <i class="bi bi-hourglass-split me-2"></i>
                        Em Revisão
                    </a>

                    <a class="nav-link {{ request()->routeIs('painel.painel_autor.submissao_rejeitados') ? 'active' : '' }}"
                       href="{{ route('painel.painel_autor.submissao_rejeitados') }}">
                        <i class="bi bi-x-circle me-2"></i>
                        Rejeitadas
                    </a>
                </div>
            </li>
        </ul>
    </div>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer p-3">
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
               data-bs-toggle="dropdown">
                <div class="user-avatar me-2">
                    {{ strtoupper(substr(Auth::guard('autor')->user()->nome, 0, 1)) }}
                </div>
                <small>{{ Auth::guard('autor')->user()->nome }}</small>
            </a>

            <ul class="dropdown-menu dropdown-menu-dark shadow">
                <li>
                    <a href="{{ route('painel.painel_autor.perfil', Auth::guard('autor')->user()->id) }}"
                       class="dropdown-item">
                        <i class="bi bi-person me-2"></i> Perfil
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('autor.logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Terminar sessão
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

</div>
