@extends('layouts.app_admin')
@section('admin_edicoes')

    <!-- Sidebar -->
    @include('components.sidebar')
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        @include('components.topbar_app')

        <!-- Content Area -->
        <main class="content-area">
            <div class="container">

                <!-- Alertas -->
                @include('components.alert')

                <!-- Page Header -->
                <div class="page-header-row">
                    <div>
                        <h2 class="page-title">Nova Edição</h2>
                        <p class="page-subtitle">Registre as informações da nova edição</p>
                    </div>
                    <a href="{{ route('edicoes.index') }}" class="btn-custom">
                        <i class="bi bi-arrow-left"></i> Todas as edições
                    </a>
                </div>

                <div class="form-container">
                    <form action="{{ route('edicoes.store') }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="form-section">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="volume" class="form-label">Volume *</label>
                                    <input type="text" class="form-control" id="volume" name="volume" required>
                                    @error('volume') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="volume_numero" class="form-label">Volume número *</label>
                                    <input type="text" class="form-control" id="volume_numero" name="volume_numero" required>
                                    @error('volume_numero') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="numero" class="form-label">Número *</label>
                                    <input type="text" class="form-control" id="numero" name="numero" required>
                                    @error('numero') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="ano" class="form-label">Ano *</label>
                                    <input type="number" class="form-control" id="ano" name="ano" required>
                                    @error('ano') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="mes" class="form-label">Mês *</label>
                                    <select class="form-select" id="mes" name="mes" required>
                                        <option value="" selected disabled>Selecione o mês</option>
                                        @foreach (['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'] as $mes)
                                            <option value="{{ $mes }}">{{ $mes }}</option>
                                        @endforeach
                                    </select>
                                    @error('mes') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="data_publicacao" class="form-label">Data de Publicação *</label>
                                    <input type="date" class="form-control" id="data_publicacao" name="data_publicacao" required>
                                    @error('data_publicacao') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-12">
                                    <label for="destaque" class="form-label">Destaque da Edição *</label>
                                    <textarea name="destaque" id="destaque" class="form-control" rows="4" required></textarea>
                                    @error('destaque') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-12">
                                    <label for="banner_edicao" class="form-label">Banner da Edição *</label>
                                    <input type="file" class="form-control" name="banner_edicao" required>
                                    @error('banner_edicao') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn-custom justify-content-center">
                                <i class="bi bi-save"></i> Registar edição
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
@endsection
