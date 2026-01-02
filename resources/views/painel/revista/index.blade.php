@extends('layouts.app_admin')
@section('configuracao')
    <!-- Sidebar -->
    @include('components.sidebar')

    <!-- Main Content -->
    <div class="main-content">
        
        <!-- Topbar -->
        @include('components.topbar_app')

        <br>

        <!-- Content Area -->
        <main class="content-area">
            <div class="container">
                <!-- Page Header -->
                <div class="page-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="page-title">Configuração da Revista</h1>
                            <p class="page-subtitle">Gerencie as configurações e informações da sua revista...</p>
                        </div>
                        <a href="{{ route('painel.revista.form') }}" class="btn-custom">
                            <i class="bi bi-plus-circle"></i>
                            Nova Revista
                        </a>
                    </div>
                </div>

                <!-- Content -->
                <div class="row">
                    @forelse($revista as $rev)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card card-custom h-100">
                                <div class="card-header-custom">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">{{ $rev->nome }}</h5>
                                        <span class="status-badge status-active">Ativa</span>
                                    </div>
                                </div>
                                <div class="card-body-custom">
                                    <div class="mb-3">
                                        <span class="info-label">ISSN (caso de aplique)</span>
                                        <div class="info-value">{{ $rev->issn }}</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <span class="info-label">Área de Conhecimento</span>
                                        <div class="info-value">{{ $rev->area }}</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <span class="info-label">Localização</span>
                                        <div class="info-value">{{ $rev->pais }}</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <span class="info-label">Contato</span>
                                        <div class="info-value">{{ $rev->email_contato }}</div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <span class="info-label">Periodicidade</span>
                                        <div class="info-value">{{ $rev->periodicidade }}</div>
                                    </div>
                                    
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('painel.revista.form') }}" class="btn-custom text-center justify-content-center">
                                            <i class="bi bi-pencil-square"></i>
                                            Editar Configurações
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="card card-custom">
                                <div class="empty-state">
                                    <i class="bi bi-journal-x empty-state-icon"></i>
                                    <h3 class="mb-3" style="color: var(--primary-color);">Nenhuma Revista Configurada</h3>
                                    <p class="mb-4 text-muted">Parece que você ainda não configurou nenhuma revista. Comece criando a primeira configuração da sua revista.</p>
                                    <a href="{{ route('painel.revista.form') }}" class="btn-custom">
                                        <i class="bi bi-plus-circle"></i>
                                        Configurar Primeira Revista
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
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
@endsection