@extends('layouts.app_admin')
@section('admin_detalhes_utilizador')

    <!-- Sidebar -->
    @include('components.sidebar')

    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        @include('components.topbar_app')

        <br>

        <!-- Content Area -->
        <main class="content-area">
           <div class="container">

                <!-- Page Header -->
                <div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="page-title">Dados do utilizador</h2>
                            <p class="page-subtitle">Verifique as informações do utilizador...</p>
                        </div>
                    </div>
                 </div>
        
                <div>
                    <div class="row mb-4 p-4 shadow-sm rounded">
                            <div class="col-md-2 text-center">
                                <img src="#" class="rounded-circle mb-2" width="100" height="100" alt="Foto de Perfil">
                            </div>
                            
                            <div class="col-md-10">
                                <h2 style="color:#ffbb70"> {{ $usuario->name }}</h2>
                                <p><strong>Email:</strong> {{ $usuario->email }}</p>
                                <p><strong>Tipo:</strong> {{ $usuario->tipo }}</p>
                                <p><strong>Ativo:</strong> {{ $usuario->ativo }}</p>
                                <p><strong>Especialidade:</strong> {{ $usuario->especialidade }}</p>
                                <p><strong>Universidade:</strong> {{ $usuario->universidade }}</p>
                                <p><strong>Criado em:</strong> {{ $usuario->created_at->format('d-m-Y') }}</p>
                            </div>
                    </div>
                </div>
                
           </div>
        </main>
    </div>
@endsection