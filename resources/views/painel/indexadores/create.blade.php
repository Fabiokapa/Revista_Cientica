@extends('layouts.app_admin')
@section('indexadores')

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
                            <h2 class="page-title">Adicionar indexador</h2>
                            <p class="page-subtitle">Registre os indexadores...</p>
                        </div>
                        <a href="{{route('painel.autor.index')}}" class="btn-custom">
                            <i class="bi bi-eye"></i>
                            Todos os indexadores
                        </a>
                    </div>
                </div>

                <div class="container form-container">
                    <form action="{{route('indexadores.store')}}" method="post" autocomplete="off" enctype="multipart/form-data">
                        @csrf
        
                        <div class="form-section">
                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome do indexador *</label>
                                <input type="text" class="form-control" id="nome" name="nome" required value="{{old('nome')}}">
                                @error('nome')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        
                            <div class="mb-3">
                                <label for="email" class="form-label">Logo do indexador *</label>
                                <input type="file" class="form-control" id="logo" name="logo" required value="{{old('logo')}}">
                                @error('logo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>  
                        </div>
                            
                        <div class="d-grid">
                            <button type="submit" class="btn text-white" style="background-color: #011835">Registar</button>
                        </div>
                    </form>
                </div>
             </div>
          </main>
      </div>
@endsection