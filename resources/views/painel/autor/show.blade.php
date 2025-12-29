@extends('layouts.app_admin')
@section('admin_detalhes_autor')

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
                            <h2 class="page-title">Dados do autor</h2>
                            <p class="page-subtitle">Verifique as informações do autor</p>
                        </div>
                        @auth
                            @if (Auth::user()->tipo === 'editor_chefe')
                                <a href="{{ route('painel.autor.index') }}" class="btn-custom"><i class="bi bi-plus-circle"></i>Todos os autores</a>
                            @endif
                        @endauth
                    </div>
                 </div>
        
                <div>
                    <div class="row mb-4 p-4 shadow-sm rounded">
                            <div class="col-md-2 text-center">
                                <img src="{{ asset('storage/'.$autor->foto_perfil) }}" class="rounded-circle mb-2" width="100" height="100" alt="Foto de Perfil">
                            </div>
                            
                            <div class="col-md-10">
                            <h2 style="color:#ffbb70">{{ $autor->nome }}</h2>
                            <p><strong>Área:</strong> {{ $autor->area }}</p>
                            <p><strong>Email:</strong> {{ $autor->email }}</p>
                            <p><strong>Telefone:</strong> {{ $autor->telefone }}</p>
                            <p><strong>Instituição:</strong> {{ $autor->instituicao }}</p>
                            <p><strong>País:</strong> {{ $autor->pais }}</p>
                            <p><strong>Cidade:</strong> {{ $autor->cidade }}</p>
                            <p><strong>Orcid:</strong> {{ $autor->orcid }}</p>
                            <p><strong>Criado em:</strong> {{ $autor->created_at->format('d-m-Y') }}</p>
                            <p><strong>Mini currículo:</strong> {{ $autor->curriculo }}</p>
                            </div>
                    </div>
        
                    <h4 style="color: #011835">Artigos publicados</h4>
                    <ul>
                        @foreach($autor->artigos as $artigo)
                        <li>
                            <a href="{{ route('painel.artigo.show', $artigo->id) }}">
                                {{ $artigo->titulo }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                
           </div>
        </main>
    </div>
@endsection