<header id="header" class="header d-flex align-items-center sticky-top">
      <div class="container position-relative d-flex align-items-center justify-content-between">
        <!-- Logo -->
        <a href="{{route('site.index')}}" class="logo d-flex align-items-center me-auto me-xl-0">
            <div class="logo-img">
                <img src="/assets/img/logo_VA.png" alt="logotipo da vangarda académica">
            </div>
        </a>

        <!-- Navegação -->
        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="{{route('site.index')}}" class="{{ Request::is('index') ? 'active' : '' }}">Início</a></li>
                <li><a href="{{route('site.edicoes')}}" class="{{ Request::is('edicoes*') ? 'active' : '' }}">Edições</a></li>
                <li><a href="{{route('site.sobre_revista')}}" class="{{ Request::is('sobre_revista*') ? 'active' : '' }}">Sobre a revista</a></li>
                <li><a href="{{route('site.sobre_equipa_editoral')}}" class="{{ Request::is('sobre_equipa_editoral*') ? 'active' : '' }}">Equipa editorial</a></li>
                <li><a href="{{route('site.normas_autores')}}" class="{{ Request::is('normas_autores*') ? 'active' : '' }}">Normas para autores</a></li>
                <li><a href="{{route('site.entrar')}}" class="{{ Request::is('autor*') ? 'active' : '' }}">Autor</a></li>
                <li><a href="{{route('site.contacto')}}" class="{{ Request::is('contacto*') ? 'active' : '' }}">Contacto</a></li>
            </ul>
            <!-- Mobile Nav Toggle -->
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
      </div>
  </header>