<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vanguarda Académia - Autor</title>
    <meta name="description" content="">
    <meta name="keywords" content="">  
    

    <link href="/assets/img/logo_VA.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <link href="{{asset('/assets/css/main.css')}}" rel="stylesheet">
    <link href="{{asset('/assets/css/style.css')}}" rel="stylesheet">

    <style>
          /* Cards */
          .small-box {
            border-radius: 10px;
            padding: 20px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .small-box i {
            position: absolute;
            right: 15px;
            top: 15px;
            font-size: 3rem;
            opacity: .2;
        }
    </style>
</head>

<body>

    @yield('configuracao')
    @yield('admin_edicoes')
    @yield('admin_revisores')
    @yield('admin_detalhes_artigo')
    @yield('admin_detalhes_autor')
    @yield('admin_create_autor')
    @yield('admin_autores')
    @yield('dashboard')
    @yield('avaliacao_editor')
    @yield('detalhes_avaliacao_artigo')
    @yield('admin_detalhes_usuario')
    @yield('admin_detalhes_utilizador')

    <!-- Indexadores -->
    @yield('indexadores')

    <!-- Painel de autor -->
    @yield('autor_dashboard')
    @yield('submissao_artigo')
    @yield('minhas_submicoes')
    @yield('submissao_aprovadas')
    @yield('submissao_revisao')
    @yield('submissao_rejeitadas')
    @yield('editar_sub')
    @yield('detalhes_submissao')
    @yield('editar_submissao')
    @yield('perfil_autor')



    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Antes do </body>: jQuery + DataTable + Bootstrap 5 integration -->
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

  <!-- DataTables com Bootstrap 5 e responsivo -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

  <script>
    $(document).ready(function () {
        $('#tabelaArtigos').DataTable({
            responsive: true,
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
            }
        });
        
        $('#tabelaAutores').DataTable({
            responsive: true,
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
            }
        });

        $('#tabelaUsuario').DataTable({
            responsive: true,
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
            }
        });

        $('#tabelaRevisor').DataTable({
            responsive: true,
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
            }
        });

        $('#tabelaEdicoes').DataTable({
            responsive: true,
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
            }
        });
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const links = document.querySelectorAll("#navmenu a");
        const path = window.location.pathname;

        links.forEach(link => {
            if (link.getAttribute("href") === path.split("/").pop()) {
              link.classList.add("active");
            }
        });
    });
</script>

<script>
    // Toggle sidebar on mobile
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarToggle = document.querySelector('.topbar-toggle');
        const sidebar = document.querySelector('.sidebar');
        
        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('show');
            });
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            if (window.innerWidth < 992) {
                const isClickInsideSidebar = sidebar.contains(event.target);
                const isClickInsideToggle = sidebarToggle.contains(event.target);
                
                if (!isClickInsideSidebar && !isClickInsideToggle && sidebar.classList.contains('show')) {
                    sidebar.classList.remove('show');
                }
            }
        });
        
        // Auto-expand active menu
        const activeLink = document.querySelector('.nav-link.active');
        if (activeLink) {
            const parentCollapse = activeLink.closest('.collapse');
            if (parentCollapse) {
                const bsCollapse = new bootstrap.Collapse(parentCollapse, {
                    toggle: false
                });
                bsCollapse.show();
            }
        }
        
        // Accordion functionality - close others when one opens
        const accordionToggles = document.querySelectorAll('.accordion-toggle');
        accordionToggles.forEach(toggle => {
            toggle.addEventListener('click', function() {
                const targetId = this.getAttribute('href');
                const targetCollapse = document.querySelector(targetId);
                
                // If the clicked item is not already showing, close all others
                if (!this.classList.contains('collapsed')) {
                    accordionToggles.forEach(otherToggle => {
                        if (otherToggle !== this) {
                            const otherTargetId = otherToggle.getAttribute('href');
                            const otherCollapse = document.querySelector(otherTargetId);
                            const bsOtherCollapse = bootstrap.Collapse.getInstance(otherCollapse);
                            
                            if (bsOtherCollapse && otherCollapse.classList.contains('show')) {
                                bsOtherCollapse.hide();
                            }
                        }
                    });
                }
            });
        });
    });
</script>

<script>
    $(document).ready(function () {
        $('#meus_artigos').DataTable({
            responsive: true,
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
            }
        });
    });
</script>

</body>
</html>
