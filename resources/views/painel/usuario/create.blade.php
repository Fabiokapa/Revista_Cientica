@extends('layouts.app_admin')
@section('admin_revisores')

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
                        <h2 class="page-title">Novo Utilizador</h2>
                        <p class="page-subtitle">Registre as informações do novo utilizador</p>
                    </div>
                    <a href="{{ route('painel.usuario.index') }}" class="btn-custom">
                        <i class="bi bi-arrow-left"></i> Todos os utilizadores
                    </a>
                </div>

                <div class="form-container">
                    <form method="POST" action="{{ route('usuario.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="form-section">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Nome *</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="tipo" class="form-label">Tipo *</label>
                                    <select id="tipo" name="tipo" class="form-select" required>
                                        <option value="">— Selecione —</option>
                                        <option value="editor">Editor Científico</option>
                                        <option value="autor">Autor</option>
                                        <option value="revisor">Revisor Científico</option>
                                        <option value="revisor_externo">Revisor Externo</option>
                                        <option value="equipa_tecnica">Equipa Técnica</option>
                                        <option value="editor_chefe">Editor Chefe</option>
                                    </select>
                                    @error('tipo') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="ativo" class="form-label">Estado *</label>
                                    <select id="ativo" name="ativo" class="form-select" required>
                                        <option value="">— Selecione —</option>
                                        <option value="1" {{ old('ativo') == 1 ? 'selected' : '' }}>Activo</option>
                                        <option value="0" {{ old('ativo') == 0 ? 'selected' : '' }}>Inativo</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="especialidade" class="form-label">Especialidade *</label>
                                    <input type="text" class="form-control" id="especialidade" name="especialidade" value="{{ old('especialidade') }}" required>
                                    @error('especialidade') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="universidade" class="form-label">Universidade</label>
                                    <input type="text" class="form-control" id="universidade" name="universidade">
                                    @error('universidade') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="password" class="form-label">Senha *</label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                    @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label">Confirmar senha *</label>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                                    @error('password_confirmation') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-12">
                                    <label for="foto" class="form-label">Foto de perfil</label>
                                    <input type="file" class="form-control" id="foto" name="foto">
                                    @error('foto') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-12">
                                    <div class="form-check form-switch mt-1">
                                        <input class="form-check-input" type="checkbox"
                                               id="comissao_internacional"
                                               name="comissao_internacional"
                                               value="1"
                                               {{ old('comissao_internacional') ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold" for="comissao_internacional">
                                            Membro da Comissão Científica Internacional
                                        </label>
                                    </div>
                                    <div class="form-text">Assinale se este utilizador faz parte da comissão científica internacional da revista.</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn-custom justify-content-center">
                                <i class="bi bi-person-plus"></i> Registar utilizador
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
@endsection
