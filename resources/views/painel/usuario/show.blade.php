@extends('layouts.app_admin')
@section('admin_detalhes_utilizador')

    @include('components.sidebar')
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <div class="main-content">
        @include('components.topbar_app')
        @include('components.alert')

        <main class="content-area">
            <div class="container">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="page-title mb-0">Dados do utilizador</h2>
                        <p class="page-subtitle mb-0">Informações detalhadas do utilizador</p>
                    </div>
                    <a href="{{ route('painel.usuario.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Voltar
                    </a>
                </div>

                <div class="card shadow-sm p-4">
                    <div class="row align-items-center">

                        <!-- Foto -->
                        <div class="col-md-2 text-center mb-3 mb-md-0">
                            <img src="{{ $usuario->foto_url }}"
                                 class="rounded-circle border"
                                 width="100" height="100"
                                 style="object-fit:cover;"
                                 alt="Foto de {{ $usuario->name }}">
                        </div>

                        <!-- Dados -->
                        <div class="col-md-10">
                            <h4 style="color:#ffbb70;" class="mb-3">{{ $usuario->name }}</h4>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted small">Email</p>
                                    <p class="mb-0 fw-semibold">{{ $usuario->email }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted small">Tipo</p>
                                    <p class="mb-0">
                                        <span class="badge bg-light text-dark border">
                                            {{ ucfirst(str_replace('_', ' ', $usuario->tipo)) }}
                                        </span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted small">Estado</p>
                                    <p class="mb-0">
                                        @if($usuario->ativo)
                                            <span class="badge bg-success">Activo</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Inactivo</span>
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted small">Especialidade</p>
                                    <p class="mb-0 fw-semibold">{{ $usuario->especialidade ?? '—' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted small">Universidade</p>
                                    <p class="mb-0 fw-semibold">{{ $usuario->universidade ?? '—' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted small">Registado em</p>
                                    <p class="mb-0 fw-semibold">{{ $usuario->created_at->format('d-m-Y') }}</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </main>
    </div>
@endsection
