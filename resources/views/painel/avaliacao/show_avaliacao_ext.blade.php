@extends('layouts.app_admin')
@section('admin_detalhes_artigo')


    <!-- Sidebar -->
    @include('components.sidebar')


    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        @include('components.topbar_app')

        <!-- Content Area -->
        <main class="content-area">
            <section>
                <div class="container">
                    <!-- Page Header -->
                    <div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="page-title">Avaliação dos dado revisor externo</h2>
                                <p class="page-subtitle">Visualize os dados dos aqui</p>
                            </div>
                        </div>
                    </div>
        
                    <div class="card shadow rounded">
                        <div class="card-body">
                            <div class="row">
                                <!-- Coluna Esquerda: Dados -->
                                <div class="col-md-8 border-end p-5">
                                    <h3 class="card-title text-dark mb-3 fw-bold text-uppercase"></h3>
        
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <strong>Criterio de originalidade: {{$avaliacao_revisor->criterio_originalidade}}</strong> 
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Criterio de relevância: {{$avaliacao_revisor->criterio_relevancia}}</strong>
                                        </div>
                                    </div>

                                    <div class="row mb-3">            
                                        <div class="col-md-6">
                                            <strong>Criterio de clareza:</strong>
                                            <p>
                                              {{$avaliacao_revisor->criterio_clareza}}
                                            </p>
                                        </div>

                                        <div class="col-md-6">
                                            <strong>Nota final:</strong>
                                            <p>
                                                {{$avaliacao_revisor->nota_final}}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="row mb-3">            
                                        <div class="col-md-6">
                                            <strong>Status:</strong>
                                            <p>
                                                {{$avaliacao_revisor->status}}
                                            </p>
                                        </div>
                                    </div>
                                </div>
        
                                <!-- Coluna Direita: Botões de Documentos -->
                                <div class="col-md-4 d-flex flex-column gap-3 p-5">
                                    <strong>Comentário</strong>
                                    <p>
                                    {{$avaliacao_revisor->comentario}}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
@endsection
