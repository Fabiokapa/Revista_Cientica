@extends('layouts.app_admin')
@section('admin_revisores')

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
                            <h2 class="page-title">Adicionar autor</h2>
                            <p class="page-subtitle">Registre as informações do autor aqui...</p>
                        </div>
                        <a href="{{route('painel.autor.index')}}" class="btn-custom">
                            <i class="bi bi-eye"></i>
                            Todos os autores
                        </a>
                    </div>
                </div>

                <div class="container form-container">
                    <form action="{{route('autor.store')}}" method="post" autocomplete="off" enctype="multipart/form-data">
                        @csrf
        
                        <div class="form-section">
                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome completo *</label>
                                <input type="text" class="form-control" id="nome" name="nome" required value="{{old('nome')}}">
                                @error('nome')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        
                            <div class="mb-3">
                                <label for="email" class="form-label">Email institucional *</label>
                                <input type="email" class="form-control" id="email" name="email" required value="{{old('email')}}">
                                @error('email')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        
                            <div class="mb-3">
                                <label for="senha" class="form-label">Senha *</label>
                                <input type="password" class="form-control" id="password" name="password" required value="{{old('senha')}}">
                            </div>
        
                            <div class="mb-3">
                                <label for="senha" class="form-label">Telefone *</label>
                                <input type="number" class="form-control" id="telefone" name="telefone" required value="{{old('telefone')}}">
                                @error('telefone')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        
                            <div class="mb-3">
                                <label for="instituicao" class="form-label">Instituição *</label>
                                <input type="text" class="form-control" id="instituicao" name="instituicao" required value="{{old('instituicao')}}">
                                @error('instituicao')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        
                            <div class="mb-3">
                                <label for="pais" class="form-label">País *</label>
                                <select class="form-select" id="pais" name="pais" required>
                                    <option value="">-- Selecione o país --</option>
                                    <option value="Angola">Angola</option>
                                    <option value="Brasil">Brasil</option>
                                    <option value="Portugal">Portugal</option>
                                    <option value="Moçambique">Moçambique</option>
                                    <option value="Outro">Outro</option>
                                </select>
                                @error('pais')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
        
                            <div class="mb-3">
                                <label for="pais" class="form-label">Cidade *</label>
                                <input type="text" name="cidade" required class="form-control" value="{{old('cidade')}}">
                                @error('cidade')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        
                            <div class="mb-3">
                                <label for="orcid" class="form-label">ORCID ID (opcional)</label>
                                <input type="text" class="form-control" id="orcid" name="orcid" placeholder="https://orcid.org/0000-0000-0000-0000">
                                @error('orcid')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        
                            <div class="mb-3">
                                <label for="curriculo" class="form-label">Link do Currículo (Lattes, ResearchGate, etc.)</label>
                                <input type="url" class="form-control" id="curriculo" name="curriculo">
                                @error('curriculo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        
                            <div class="mb-3">
                                <label for="area" class="form-label">Área de atuação *</label>
                                <input type="text" class="form-control" id="area" name="area" required placeholder="Ex: Ciências Sociais, Saúde Pública...">
                                @error('area')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        
                            <div class="mb-3">
                                <label class="form-label">Conflito de interesses *</label>
                                <select class="form-select" name="conflito" required>
                                    <option value="">-- Selecione --</option>
                                    <option value="nenhum">Declaro que não há conflito de interesses</option>
                                    <option value="sim">Sim, existe conflito (será explicado ao submeter o artigo)</option>
                                </select>
                                @error('conflito')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        
                            <div class="mb-4 form-check">
                                <input class="form-check-input" type="checkbox" id="termos" name="termos" required>
                                <label class="form-check-label" for="termos">
                                    Declaro que li e aceito a <a href="{{ route('site.politica_acesso_aberto_direito') }}" target="_blank">política editorial</a> da revista.
                                </label>    
                            </div>
                        </div>
                            
                        <div class="d-grid">
                            <button type="submit" class="btn text-white" style="background-color: #011835">Registe</button>
                        </div>
                    </form>
                </div>
             </div>
          </main>
      </div>
@endsection