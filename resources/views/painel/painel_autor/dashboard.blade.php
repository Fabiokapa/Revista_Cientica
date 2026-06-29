@extends('layouts.app_admin')
@section('autor_dashboard')

    @include('components.sidebar_app')
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <div class="main-content">
        @include('components.topbar')

        <main class="content-area">
            @include('components.alert')

            <div class="container">

                <div class="page-header-row">
                    <div>
                        <h2 class="page-title">Painel do Autor</h2>
                        <p class="page-subtitle">Bem-vindo, <strong>{{ Auth::guard('autor')->user()->nome }}</strong></p>
                    </div>
                    <a href="{{ route('painel.painel_autor.submissao') }}" class="btn-custom">
                        <i class="bi bi-upload me-1"></i> Submeter artigo
                    </a>
                </div>

                {{-- Stat Cards --}}
                <div class="row g-3 mb-4">

                    <div class="col-6 col-lg-3">
                        <a href="{{ route('painel.painel_autor.minhas_submicoes') }}" class="text-decoration-none">
                            <div class="stat-card stat-card-blue">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="stat-label">Total Submetidos</p>
                                        <h3 class="stat-number">{{ $total_artigos ?? 0 }}</h3>
                                    </div>
                                    <div class="stat-icon-box">
                                        <i class="bi bi-folder"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-lg-3">
                        <a href="{{ route('painel.painel_autor.submissao_aprovadas') }}" class="text-decoration-none">
                            <div class="stat-card stat-card-green">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="stat-label">Aprovados</p>
                                        <h3 class="stat-number">{{ $artigos_aprovado ?? 0 }}</h3>
                                    </div>
                                    <div class="stat-icon-box">
                                        <i class="bi bi-check-circle"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-lg-3">
                        <a href="{{ route('painel.painel_autor.submissao_revisao') }}" class="text-decoration-none">
                            <div class="stat-card stat-card-gold">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="stat-label">Em Revisão</p>
                                        <h3 class="stat-number">{{ $artigos_revisao ?? 0 }}</h3>
                                    </div>
                                    <div class="stat-icon-box">
                                        <i class="bi bi-hourglass-split"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-lg-3">
                        <a href="{{ route('painel.painel_autor.submissao_rejeitados') }}" class="text-decoration-none">
                            <div class="stat-card stat-card-red">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="stat-label">Rejeitados</p>
                                        <h3 class="stat-number">{{ $artigos_rejeitados ?? 0 }}</h3>
                                    </div>
                                    <div class="stat-icon-box">
                                        <i class="bi bi-x-circle"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                </div>

            </div>
        </main>
    </div>

@endsection
