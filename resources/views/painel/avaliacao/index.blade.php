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
                                <h2 class="page-title">Todas as avaliações</h2>
                                <p class="page-subtitle">Gerencie avaliações da revista aqui </p>
                            </div>
                        </div>
                    </div>
                
                    <div class="table-responsive">
                        <table id="tabelaRevisor" class="table table-bordered align-middle">
                            <thead class="table-light">
                            <tr>
                                <th>Nome artigo</th>
                                <th>Veredito revisor</th>
                                <th>Veredito editor</th>
                                <th>Status</th>
                                <th>Criterio de relevancia</th>
                                <th>Acções</th>
                            </tr>
                            </thead>

                            <tbody>
                                @foreach ($avaliacao as $key => $value)
                                    <tr>
                                        <td>{{ $value->artigo->titulo }}</td>
                                        <td>{{ $value->veredito_revisor }}</td>
                                        <td>{{ $value->veredito_editor }}</td>
                                        <td>{{ $value->status }}</td>
                                        <td>{{ $value->criterio_relevancia ?? 'N/A' }}</td>
                                        <td>
                                            <!-- Botões -->
                                            @auth
                                                @if (Auth::user()->tipo === 'editor_chefe' || Auth::user()->tipo === 'editor')
                                                    <a href="{{ route('painel.avaliacao.avaliacao_editor', $value->id) }}"  class="btn btn-sm btn-outline-danger"> Decisões editoriais</a>
                                                @endif
                                            @endauth
                                            
                                            @auth
                                                @if (Auth::user()->tipo === 'editor_chefe')
                                                    <a href="{{route('painel.avaliacao.avaliacao_edtor_chefe', $value->artigo->id)}}" class="btn btn-sm btn-outline-warning">Finalizar</a>
                                                @endif
                                            @endauth
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
@endsection