@extends('layouts.app_admin')
@section('admin_revisores')
    <!-- Sidebar -->
    @include('components.sidebar')
  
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
                    <div class="page-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="page-title">Adicionar usuário</h2>
                                <p class="page-subtitle">Registre as informações da edição</p>
                            </div>
                            <a href="{{route('painel.usuario.index')}}" class="btn-custom">
                                <i class="bi bi-eye"></i>
                                Todos os usuários
                            </a>
                        </div>
                    </div>
                    
                    <div class="container form-container">
                        <form method="POST" action="{{ route('usuario.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-section">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Nome</label>
                                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                                        @error('name')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="text" class="form-control" id="email" value="{{ old('email') }}" name="email" required>
                                        @error('email')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                
                                    <div class="mb-3">
                                        <label for="tipo" class="form-label">Tipo usuário*</label>
                                        <select id="tipo" name="tipo" class="form-select" value="{{ old('tipo') }}" required>
                                            <option value="">-- Selecione --</option>
                                            <option value="editor">Editor Científico</option>
                                            <option value="autor">autor</option>
                                            <option value="revisor">Revisor Científico</option>
                                            <option value="equipa_tecnica">Equipa Técnica</option>
                                            <option value="editor_chefe">editor_chefe</option>
                                        </select>
                                        @error('tipo')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                
                                    <div class="mb-3">
                                        <label for="ativo" class="form-label">Activo *</label>
                                        <select id="ativo" name="ativo" class="form-select" value="{{ old('ativo') }}" required>
                                            <option value="">-- Selecione --</option>
                                            <option value="1" {{ old('ativo') == 1 ? 'selected' : '' }}>Activo</option>
                                            <option value="0" {{ old('ativo') == 0 ? 'selected' : '' }}>Inativo</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="especialidade" class="form-label">Especialidade</label>
                                        <input type="text" class="form-control" id="especialidade" value="{{ old('especialidade') }}" name="especialidade" required>
                                        @error('especialidade')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="universidade" class="form-label">Universidade</label>
                                        <input type="text" class="form-control" id="universidade" value="{{ old('universidade') }}" name="universidade">
                                        @error('universidade')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="password" class="form-label">Senha *</label>
                                        <input type="password" class="form-control" id="password" value="{{ old('password') }}" name="password" required>
                                        @error('password')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="password_confirmation" class="form-label">Confirmar senha *</label>
                                        <input type="password" class="form-control" id="password_confirmation"  value="{{ old('password_confirmation') }}" name="password_confirmation" required>
                                        @error('password_confirmation')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="foto" class="form-label">foto *</label>
                                        <input type="file" class="form-control" id="foto" value="{{ old('foto') }}" name="foto">
                                        @error('foto')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                            </div>
                                
                            <div class="d-grid">
                                <button type="submit" class="btn text-white p-2" style="background-color: #011835">Registrar</button>
                            </div>
                        </form>
                    </div>
                </div>
          </main>
      </div>
@endsection