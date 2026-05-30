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
                                <h2 class="page-title">Todas as avaliações</h2>
                                <p class="page-subtitle">Gerencie avaliações da revista aqui </p>
                            </div>
                        </div>
                    </div>
                
                    <table class="js-datatable table align-middle table-striped table-hover w-100">
                        <thead class="table-light">
                            <tr>
                                <th data-priority="1">Nome artigo</th>
                                <th data-priority="2">Status</th>
                                <th data-priority="3">Criterio de relevancia</th>
                                <th data-priority="1">Acções</th>
                            </tr>
                        </thead>

                            <tbody>
                                @foreach ($avaliacao as $key => $value)
                                    <tr>
                                        <td>{{ $value->artigo->titulo }}</td>
                                        <td>{{ $value->status }}</td>
                                        <td>{{ $value->criterio_relevancia ?? 'N/A' }}</td>
                                        <td>
                                            <!-- Botões -->
                                            @auth
                                                @if (Auth::user()->tipo === 'editor_chefe' || Auth::user()->tipo === 'editor')
                                                    <a href="{{ route('painel.avaliacao.avaliacao_editor', $value->id) }}"  class="btn btn-sm btn-outline-danger"> <i class="bi bi-clipboard2-check"></i></a>
                                                @endif
                                            @endauth
                                            
                                            @auth
                                                @if (Auth::user()->tipo === 'editor_chefe')
                                                    <a href="{{route('painel.avaliacao.avaliacao_edtor_chefe', $value->artigo->id)}}" class="btn btn-sm btn-outline-warning"><i class="bi bi-check2-square"></i></a>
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