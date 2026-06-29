<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vanguarda Académica</title>
    <meta name="description" content="">

    <link href="/assets/img/logo_VA.png" rel="icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">

    {{-- Bootstrap + ícones (local, uma única cópia) --}}
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">

    {{-- DataTables --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

    {{-- CSS da aplicação --}}
    <link href="{{ asset('/assets/css/main.css') }}" rel="stylesheet">
    <link href="{{ asset('/assets/css/style.css') }}" rel="stylesheet">

    @stack('styles')
</head>

<body>

    @yield('configuracao')
    @yield('dashboard')
    @yield('admin_edicoes')
    @yield('admin_revisores')
    @yield('admin_detalhes_artigo')
    @yield('admin_detalhes_autor')
    @yield('admin_create_autor')
    @yield('admin_autores')
    @yield('avaliacao_editor')
    @yield('detalhes_avaliacao_artigo')
    @yield('admin_detalhes_usuario')
    @yield('admin_detalhes_utilizador')
    @yield('indexadores')

    {{-- Painel do autor --}}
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

    {{-- jQuery (uma única cópia) --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- DataTables --}}
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

    <script>
    $(document).ready(function () {
        $('table.js-datatable').each(function () {
            $(this).DataTable({
                responsive: true,
                language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json' }
            });
        });
    });
    </script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebarToggle = document.querySelector('.topbar-toggle');
        const sidebar       = document.querySelector('.sidebar');
        const overlay       = document.getElementById('sidebarOverlay');

        function openSidebar() {
            sidebar.classList.add('show');
            if (overlay) overlay.classList.add('show');
        }

        function closeSidebar() {
            sidebar.classList.remove('show');
            if (overlay) overlay.classList.remove('show');
        }

        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', function () {
                sidebar.classList.contains('show') ? closeSidebar() : openSidebar();
            });
        }

        if (overlay) {
            overlay.addEventListener('click', closeSidebar);
        }

        // Auto-expandir menu activo
        const activeLink = document.querySelector('.nav-link.active');
        if (activeLink) {
            const parentCollapse = activeLink.closest('.collapse');
            if (parentCollapse) {
                new bootstrap.Collapse(parentCollapse, { toggle: false }).show();
            }
        }

        // Accordion: fechar outros ao abrir um
        document.querySelectorAll('.accordion-toggle').forEach(function (toggle) {
            toggle.addEventListener('click', function () {
                if (!this.classList.contains('collapsed')) {
                    document.querySelectorAll('.accordion-toggle').forEach(function (other) {
                        if (other !== toggle) {
                            const col = document.querySelector(other.getAttribute('href'));
                            const inst = col && bootstrap.Collapse.getInstance(col);
                            if (inst && col.classList.contains('show')) inst.hide();
                        }
                    });
                }
            });
        });
    });
    </script>

    {{-- Loading global em submissões de formulários --}}
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('form:not([data-no-loading])').forEach(function (form) {
            form.addEventListener('submit', function () {
                const btn = form.querySelector('[type="submit"]:not([data-no-loading])');
                if (!btn || btn.disabled) return;
                const originalHtml  = btn.innerHTML;
                const originalWidth = btn.getBoundingClientRect().width;
                btn.style.minWidth  = originalWidth + 'px';
                btn.disabled        = true;
                btn.innerHTML       = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span><span>A processar…</span>';
                window.addEventListener('pageshow', function () {
                    btn.disabled       = false;
                    btn.innerHTML      = originalHtml;
                    btn.style.minWidth = '';
                }, { once: true });
            });
        });
    });
    </script>

    @stack('scripts')

</body>
</html>
