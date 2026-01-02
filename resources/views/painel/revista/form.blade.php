@extends('layouts.app_admin')
@section('configuracao')

    <!-- Sidebar -->
    @include('components.sidebar')

    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        @include('components.topbar_app')

        <br>

        <!-- Alert -->
        @include('components.alert')


        <!-- Content Area -->
        <main class="content-area">
            <div class="container">

                <!-- Page Header -->
                <div class="page-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="page-title">Configurar revista</h2>
                            <p class="page-subtitle">Configure as informações da revista...</p>
                        </div>
                        <a href="{{route('painel.revista.index')}}" class="btn-custom">
                            <i class="bi bi-eye"></i>
                            Visualizar revista
                        </a>
                    </div>
                </div>


                <div class="container form-container">                
                    <form action="{{ route('revista.store') }}" method="post">
                        @csrf
                        <div class="form-section">
                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome</label>
                                <input type="text" class="form-control" id="nome" name="nome" value="{{ old('nome', $revista->nome) }}" required>
                                @error('nome') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <label for="issn" class="form-label">Issn (caso se aplique)</label>
                                <input type="text" class="form-control" id="issn" name="issn" value="{{ old('issn', $revista->issn) }}">
                                @error('issn') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Área</label>
                                <input type="text" name="area" class="form-control" value="{{ old('area', $revista->area) }}" required>
                                @error('area') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <label for="pais" class="form-label">País</label>
                                <input type="text" class="form-control" id="pais" name="pais" value="{{ old('pais', $revista->pais) }}" required>
                                @error('pais') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="periodicidade" class="form-label">Periodicidade</label>
                                <input type="text" class="form-control" id="periodicidade" name="periodicidade" value="{{ old('periodicidade', $revista->periodicidade) }}" required>
                                @error('periodicidade') <span class="text-danger">{{ $message }}</span> @enderror
                            </di
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email_contato" value="{{ old('email_contato', $revista->email_contato) }}" required>
                                @error('email_contato') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="form-section">
                            <button type="submit" class="btn w-100 text-white" style="background-color: #011835">
                                {{ $revista->exists ? 'Atualizar' : 'Registar' }}
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </main>
    </div>
@endsection