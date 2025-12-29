@extends('layouts.app_admin')
@section('avaliacao_editor')

    <!-- Sidebar -->
    @include('components.sidebar')

    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        @include('components.topbar_app')

        <br>

        <!-- Alertas -->
        @include('components.alert')

        <!-- Content Area -->
        <main class="content-area">
            <div class="container">
                 <!-- Page Header -->
                <div class="page-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="page-title">Edição editor</h2>
                            <p class="page-subtitle">Edite os artigos da revista aqui...</p>
                        </div>
                        <div>
                            <a href="{{ url()->previous() }}" class="btn text-white" style="background-color:#ffbb70;">
                                visualizar artigo
                            </a>
                            <a href="{{ url()->previous() }}" class="btn text-white" style="background-color:#ffbb70;">
                                voltar
                            </a>
                        </div>
                    </div>
                </div>
    
                <div class="row g-4">
                    <!-- Lado esquerdo: dados do artigo -->
                    <div class="col-md-6">
                        <div class="card p-4 shadow-sm">
                            <h4 class="mb-3"><i class="fas fa-file-alt me-2"></i>Detalhes do artigo</h4>
                            <p><strong>Título: </strong>{{$artigo->titulo}}</p>
                            <p><strong>Autor: </strong>{{$artigo->autor_nome}}</p>
                            <p><strong>Data de Submissão: </strong> 15-07-2025</p>
                            <p><strong>Resumo: </strong>{{$artigo->resumo}}</p>
                        </div>
                    </div>

                    <!-- Lado direito: formulário de avaliação -->
                    <div class="col-md-6">
                        <div class="card p-4 shadow-sm">
                            <h4 class="mb-3"><i class="fas fa-check-circle me-2"></i>Operações</h4>
                            <form action="{{ route('painel.avaliacao.AvaliacaoEdit', $artigo->id ) }}" method="POST" id="formAvaliacao" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                
                                <div class="mb-3">
                                    <label for="artigo_revisado" class="form-label" style="color: #011835">
                                        Carregar artigo revisado *
                                    </label>
                                    <div class="file-drop-area" id="drop-area">
                                        <span class="file-drop-message">Arraste o arquivo aqui ou clique para selecionar</span>
                                        <input type="file" class="form-control" id="artigo_revisado" name="artigo_revisado" required>
                                    </div>
                                    <div class="file-name" id="file-name"></div>
                                </div>

                                <div class="mb-3">
                                    <label for="introducao" class="form-label">Introdução</label>
                                    <textarea name="introducao" class="form-control" id="" cols="30" rows="10" required></textarea>
                                    @error('introducao')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="edicao_id" class="form-label">Indicar edição</label>
                                    <select class="form-select" id="edicao_id" name="edicao_id" required>
                                        <option value="">-- Selecione --</option>
                                        @foreach ($edicoes as $key => $value)
                                            <option value="{{$value->id}}">{{$value->volume}}{{$value->volume_numero}} N.{{$value->numero}} ,{{$value->ano}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <input type="hidden" name="artigo_id" value="{{$artigo->id}}">
                            
                                <button type="submit" class="btn w-100 text-white" style="background-color: #011835">Enviar edição</button>
                            </form>                                                                
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
            const dropArea = document.getElementById("drop-area");
            const fileInput = document.getElementById("artigo_revisado");
            const fileNameDisplay = document.getElementById("file-name");
        
            dropArea.addEventListener("dragover", (e) => {
                e.preventDefault();
                dropArea.classList.add("dragover");
            });
        
            dropArea.addEventListener("dragleave", () => {
                dropArea.classList.remove("dragover");
            });
        
            dropArea.addEventListener("drop", (e) => {
                e.preventDefault();
                dropArea.classList.remove("dragover");
        
                if (e.dataTransfer.files.length) {
                    fileInput.files = e.dataTransfer.files;
                    fileNameDisplay.textContent = "Selecionado: " + e.dataTransfer.files[0].name;
                }
            });
        
            fileInput.addEventListener("change", () => {
                if (fileInput.files.length) {
                    fileNameDisplay.textContent = "Selecionado: " + fileInput.files[0].name;
                }
            });
    </script>
@endsection