@extends('layouts.app_admin')
@section('autor_dashboard')

    <!-- Sidebar -->
    @include('components.sidebar_app')

    <!-- Main Content -->
    <div class="main-content">
        
        <!-- Topbar -->
        @include('components.topbar')

        <!-- Content Area -->
        <main class="content-area">
            
            <!-- Alertas -->
            @include('components.alert')
            
            <section class="section">
                <div class="container">
                    <h2 class="mb-3" style="color: #011835">Painel do autor/a</h2>
                    <div class="alert mb-4" style="background-color: #0118353f" role="alert">
                        Bem-vindo, <strong>{{ Auth::guard('autor')->user()->nome }}</strong>! Aqui você pode acompanhar suas submissões, enviar novos artigos e receber notificações da equipe editorial.
                    </div>
                </div>
    
                <div class="container">        
                    <div class="row g-3">

                        <div class="col-md-3">
                            <a href="{{route('painel.painel_autor.minhas_submicoes')}}">
                                <div class="small-box" style="background:#ffbb70">
                                    <h3>{{$total_artigos ?? 0}}</h3>
                                    <p>Total Submissões</p>
                                    <i class="bi bi-folder"></i>
                                </div>
                            </a>
                        </div>
        
                        <div class="col-md-3">
                            <a href="{{route('painel.painel_autor.submissao_aprovadas')}}">
                                <div class="small-box" style="background:#ffbb70">
                                    <h3>{{$artigos_aprovado ?? 0}}</h3>
                                    <p>Aprovados</p>
                                    <i class="bi bi-check-circle"></i>
                                </div>
                            </a>
                        </div>
        
                        <div class="col-md-3">
                            <a href="{{route('painel.painel_autor.submissao_revisao')}}">
                            <div class="small-box" style="background:#ffbb70; color:#000">
                                <h3>{{$artigos_revisao ?? 0}}</h3>
                                <p>Em Revisão</p>
                                <i class="bi bi-arrow-repeat"></i>
                            </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href="{{route('painel.painel_autor.submissao_rejeitados')}}">
                                <div class="small-box" style="background:#ffbb70">
                                    <h3>{{$artigos_rejeitados ?? 0}}</h3>
                                    <p>Rejeitados</p>
                                    <i class="bi bi-x-circle"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
@endsection