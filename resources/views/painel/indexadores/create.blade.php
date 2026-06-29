@extends('layouts.app_admin')
@section('indexadores')

    <!-- Sidebar -->
    @include('components.sidebar')
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        @include('components.topbar_app')

        <!-- Alertas -->
        @include('components.alert')

        <!-- Content Area -->
        <main class="content-area">
            <div class="container">
                <!-- Page Header -->
                <div class="page-header-row">
                    <div>
                        <h2 class="page-title">Novo Indexador</h2>
                        <p class="page-subtitle">Adicione um novo indexador à revista</p>
                    </div>
                    <a href="{{ route('painel.indexadores.index') }}" class="btn-custom">
                        <i class="bi bi-arrow-left"></i> Todos os indexadores
                    </a>
                </div>

                <div class="form-container">
                    <form action="{{ route('indexadores.store') }}" method="post" autocomplete="off" enctype="multipart/form-data">
                        @csrf
                        <div class="form-section">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nome" class="form-label">Nome do indexador *</label>
                                    <input type="text" class="form-control" id="nome" name="nome" required value="{{ old('nome') }}">
                                    @error('nome') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="logo" class="form-label">Logo do indexador *</label>
                                    <input type="file" class="form-control" id="logo" name="logo" required>
                                    @error('logo') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn-custom justify-content-center">
                                <i class="bi bi-save"></i> Registar indexador
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
@endsection
