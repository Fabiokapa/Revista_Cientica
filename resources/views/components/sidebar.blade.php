<div class="sidebar d-flex flex-column">

    <!-- Sidebar Header -->
    <div class="sidebar-header d-flex align-items-center justify-content-center">
        <a href="{{ route('painel.admin.dashboard') }}" class="d-flex align-items-center text-decoration-none">
            <img src="/assets/img/logo_VA.png" alt="Logo do Sistema" class="sidebar-logo me-2">
        </a>
    </div>

    <!-- Sidebar Navigation -->
    <div class="sidebar-nav flex-grow-1">
        <ul class="nav flex-column">

            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('painel.admin.dashboard') ? 'active' : '' }}"
                   href="{{ route('painel.admin.dashboard') }}">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>
            </li>

            
            <!-- Revista -->
            @auth
                @if (Auth::user()->tipo === 'editor_chefe')
                    <li class="nav-item">
                        <a class="nav-link accordion-toggle {{ request()->routeIs('painel.revista.*') ? '' : 'collapsed' }}"
                        data-bs-toggle="collapse"
                        href="#revistaMenu"
                        aria-expanded="{{ request()->routeIs('painel.revista.*') ? 'true' : 'false' }}">
                            <i class="bi bi-journal-text"></i>
                            Revista
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>

                        <div class="collapse nav-collapse {{ request()->routeIs('painel.revista.*') ? 'show' : '' }}"
                            id="revistaMenu" data-bs-parent=".sidebar-nav">
                            <a class="nav-link {{ request()->routeIs('painel.revista.form') ? 'active' : '' }}"
                            href="{{ route('painel.revista.form') }}">
                                <i class="bi bi-gear"></i>
                                Configuração
                            </a>
                        </div>
                    </li>
                @endif
            @endauth

            <!-- Autores -->
            @auth
                @if (Auth::user()->tipo === 'editor_chefe')
                    <li class="nav-item">
                        <a class="nav-link accordion-toggle {{ request()->routeIs('painel.autor.*') ? '' : 'collapsed' }}"
                        data-bs-toggle="collapse"
                        href="#autoresMenu"
                        aria-expanded="{{ request()->routeIs('painel.autor.*') ? 'true' : 'false' }}">
                            <i class="bi bi-people"></i>
                            Autores
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>

                        <div class="collapse nav-collapse {{ request()->routeIs('painel.autor.*') ? 'show' : '' }}"
                            id="autoresMenu" data-bs-parent=".sidebar-nav">
                            <a class="nav-link {{ request()->routeIs('painel.autor.index') ? 'active' : '' }}"
                            href="{{ route('painel.autor.index') }}">
                                <i class="bi bi-list-ul"></i>
                                Todos os autores
                            </a>
                            <a class="nav-link {{ request()->routeIs('painel.autor.create') ? 'active' : '' }}"
                            href="{{ route('painel.autor.create') }}">
                                <i class="bi bi-person-plus"></i>
                                Novo autor
                            </a>
                        </div>
                    </li>
                @endif
            @endauth

            <!-- Artigos -->
            <li class="nav-item">
                <a class="nav-link accordion-toggle {{ request()->routeIs('artigos.*') ? '' : 'collapsed' }}"
                   data-bs-toggle="collapse"
                   href="#artigosMenu"
                   aria-expanded="{{ request()->routeIs('artigos.*') ? 'true' : 'false' }}">
                    <i class="bi bi-file-earmark-text"></i>
                    Artigos
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>

                <div class="collapse nav-collapse {{ request()->routeIs('artigos.*') ? 'show' : '' }}" id="artigosMenu" data-bs-parent=".sidebar-nav">
                    <a class="nav-link {{ request()->routeIs('artigos.index') ? 'active' : '' }}"
                       href="{{ route('artigos.index') }}">
                        <i class="bi bi-list-ul"></i>
                        Todos artigos
                    </a>
                </div>
            </li>

            @auth
                @if (Auth::user()->tipo === 'editor_chefe')
                    <!-- Edições -->
                    <li class="nav-item">
                        <a class="nav-link accordion-toggle {{ request()->routeIs('edicoes.*') ? '' : 'collapsed' }}"
                        data-bs-toggle="collapse"
                        href="#edicoesMenu"
                        aria-expanded="{{ request()->routeIs('edicoes.*') ? 'true' : 'false' }}">
                            <i class="bi bi-collection"></i>
                            Edições
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>

                        <div class="collapse nav-collapse {{ request()->routeIs('edicoes.*') ? 'show' : '' }}"
                            id="edicoesMenu" data-bs-parent=".sidebar-nav">
                            <a class="nav-link {{ request()->routeIs('edicoes.index') ? 'active' : '' }}"
                            href="{{ route('edicoes.index') }}">
                                <i class="bi bi-list-ul"></i>
                                Todas as edições
                            </a>
                            <a class="nav-link {{ request()->routeIs('edicoes.create') ? 'active' : '' }}"
                            href="{{ route('edicoes.create') }}">
                                <i class="bi bi-plus-circle"></i>
                                Nova edição
                            </a>
                        </div>
                    </li>
                @endif
            @endauth

            <!-- Usuários -->
            @auth
                @if (Auth::user()->tipo === 'editor_chefe')
                    <li class="nav-item">
                        <a class="nav-link accordion-toggle {{ request()->routeIs('painel.usuario.*') ? '' : 'collapsed' }}" data-bs-toggle="collapse" href="#usuariosMenu" role="button" 
                        aria-expanded="{{ request()->routeIs('painel.usuario.*') ? 'true' : 'false' }}" aria-controls="usuariosMenu">
                            <i class="bi bi-person-badge"></i>
                            Utilizadores
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>
                        <div class="collapse nav-collapse" id="usuariosMenu" data-bs-parent=".sidebar-nav">
                            <a class="nav-link  {{request()->routeIs('painel.usuario.index') ? 'active' : ''}}" href="{{ route('painel.usuario.index') }}">
                                <i class="bi bi-list-ul"></i>
                                Todos os utilizadores
                            </a>
                            <a class="nav-link {{request()->routeIs('painel.usuario.create') ? 'active' : ''}}"" href="{{ route('painel.usuario.create') }}">
                                <i class="bi bi-person-plus"></i>
                                Novo utilizador
                            </a>
                        </div>
                    </li>
                @endif
            @endauth

            <!-- Avaliações -->
            @auth
                @if (Auth::user()->tipo === 'editor_chefe')
                    <li class="nav-item">
                        <a class="nav-link accordion-toggle {{ request()->routeIs('painel.avaliacao.*') ? '' : 'collapsed' }}"
                           data-bs-toggle="collapse"
                           href="#avaliacoesMenu"
                           aria-expanded="{{ request()->routeIs('painel.avaliacao.*') ? 'true' : 'false' }}">
                            <i class="bi bi-clipboard-check"></i>
                            Avaliações
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>

                        <div class="collapse nav-collapse {{ request()->routeIs('painel.avaliacao.*') ? 'show' : '' }}"
                             id="avaliacoesMenu" data-bs-parent=".sidebar-nav">
                            <a class="nav-link {{ request()->routeIs('painel.avaliacao.index') ? 'active' : '' }}"
                               href="{{ route('painel.avaliacao.index') }}">
                                <i class="bi bi-list-ul"></i>
                                Todas as avaliações
                            </a>
                            <a class="nav-link {{ request()->routeIs('painel.avaliacao.artigos_avaliacao') ? 'active' : '' }}"
                               href="{{ route('painel.avaliacao.artigos_avaliacao') }}">
                                <i class="bi bi-clock-history"></i>
                                Em avaliação
                            </a>
                        </div>
                    </li>
                @endif
            @endauth

            <!-- Indexadores -->
            @auth
                @if (Auth::user()->tipo === 'editor_chefe')
                    <li class="nav-item">
                        <a class="nav-link accordion-toggle {{ request()->routeIs('painel.indexadores.*') ? '' : 'collapsed' }}"
                            data-bs-toggle="collapse"
                            href="#indexadoresMenu"
                            aria-expanded="{{ request()->routeIs('painel.indexadores.*') ? 'true' : 'false' }}">
                            <i class="bi bi-clipboard-check"></i>
                            Indexadores
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>

                        <div class="collapse nav-collapse {{ request()->routeIs('painel.indexadores.*') ? 'show' : '' }}"
                            id="indexadoresMenu" data-bs-parent=".sidebar-nav">
                            <a class="nav-link {{ request()->routeIs('painel.indexadores.index') ? 'active' : '' }}"
                                href="{{ route('painel.indexadores.index') }}">
                                <i class="bi bi-list-ul"></i>
                                Todos os indexadores
                            </a>
                            <a class="nav-link {{ request()->routeIs('painel.indexadores.create') ? 'active' : '' }}"
                                href="{{ route('painel.indexadores.create') }}">
                                <i class="bi bi-clock-history"></i>
                                Novo indexador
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
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle"
               data-bs-toggle="dropdown">
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="d-flex flex-column">
                    <strong>{{ Auth::user()->name }}</strong>
                    <small class="text-white">{{ Auth::user()->tipo }}</small>
                </div>
            </a>

            <ul class="dropdown-menu dropdown-menu-dark text-small shadow" style="background-color: #ffbb70;">
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-white">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Terminar sessão
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

</div>
