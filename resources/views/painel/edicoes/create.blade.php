@extends('layouts.app_admin')
@section('admin_edicoes')
    <!-- Sidebar -->
@include('components.sidebar')
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->

        @include('components.topbar_app')

        <!-- Content Area -->
        <main class="content-area">
            <!-- Page Header -->
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="page-title">Criar nova edicão</h2>
                        <p class="page-subtitle">Registre as informações da edição...</p>
                    </div>
                    <a href="{{route('edicoes.index')}}" class="btn-custom">
                        <i class="bi bi-eye"></i>
                        Todas as edições
                    </a>
                </div>
            </div>

            <!-- Alertas -->
            @include('components.alert')

            <div class="container form-container">
                <form action="{{ route('edicoes.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-section">

                        <div class="mb-3">
                            <label for="volume" class="form-label">Volume</label>
                            <input type="text" class="form-control" id="volume" name="volume" required>
                            @error('volume')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="volume_numero" class="form-label">Volume número</label>
                            <input type="text" class="form-control" id="volume_numero" name="volume_numero" required>
                            @error('volume_numero')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="numero" class="form-label">Número</label>
                            <input type="text" class="form-control" id="numero" name="numero" required>
                            @error('numero')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="ano" class="form-label">Ano</label>
                            <input type="number" class="form-control" id="ano" name="ano" required>
                            @error('ano')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="mes" class="form-label">Mês</label>
                            <select class="form-select" id="mes" name="mes" required>
                                <option value="" selected disabled>Selecione o mês</option>
                                <option value="Janeiro">Janeiro</option>
                                <option value="Fevereiro">Fevereiro</option>
                                <option value="Março">Março</option>
                                <option value="Abril">Abril</option>
                                <option value="Maio">Maio</option>
                                <option value="Junho">Junho</option>
                                <option value="Julho">Julho</option>
                                <option value="Agosto">Agosto</option>
                                <option value="Setembro">Setembro</option>
                                <option value="Outubro">Outubro</option>
                                <option value="Novembro">Novembro</option>
                                <option value="Dezembro">Dezembro</option>
                            </select>
                            @error('mes')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="destaque" class="form-label">Destaque da Edição</label>
                            <textarea name="destaque" id="destaque" class="form-control" cols="30" rows="10" required>
                            </textarea>
                            @error('destaque')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="data_publicacao" class="form-label">Data de Publicação</label>
                            <input type="date" class="form-control" id="data_publicacao" name="data_publicacao" required>
                            @error('data_publicacao')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="banner_edicao" class="form-label">Banner da Edição</label>
                            <input type="file" class="form-control" name="banner_edicao" required>
                            @error('banner_edicao')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-section">
                        <button type="submit" class="btn w-100 text-white" style="background-color: #011835">Registar</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
@endsection