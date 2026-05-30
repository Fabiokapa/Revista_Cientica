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
                    <div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="page-title">Artigos em avaliação</h2>
                                <p class="page-subtitle">Gerencie os artigos avaliados da revista aqui </p>
                            </div>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <table class="js-datatable table align-middle table-striped table-hover w-100">
                        <thead class="table-light">
                            <tr>
                                <th data-priority="1">Nome artigo</th>
                                <th data-priority="3">Veredito revisor</th>
                                <th data-priority="3">Veredito editor</th>
                                <th data-priority="2">Status</th>
                                <th data-priority="4">Criterio de relevancia</th>
                                <th data-priority="1">Acções</th>
                            </tr>
                        </thead>
                        <tbody>
                                @foreach ($avaliacao as $key => $value)
                                    <tr>
                                        <td><a href="#">{{ $value->artigo->titulo }}</a></td>
                                        <td>{{ $value->veredito_revisor }}</td>
                                        <td>{{ $value->veredito_editor }}</td>
                                        <td>{{ $value->status }}</td>
                                        <td>{{ $value->criterio_relevancia ?? 'N/A' }}</td>
                                        <td>
                                            <!-- Botões -->
                                            @auth
                                                @if (Auth::id() === $value->editor_id)
                                                    <a href="{{ route('painel.avaliacao.avaliacao_editor', $value->id) }}"  class="btn btn-sm btn-outline-danger">Notificar autor</a>
                                                @endif
                                            @endauth
                                            
                                            @auth
                                                @if (Auth::user()->tipo === 'admin')
                                                    <a href="" class="btn btn-sm btn-outline-warning">Notificar revisor</a>
                                                @endif
                                            @endauth
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                    </table>
                </div>
            </main>
        </div>
@endsection