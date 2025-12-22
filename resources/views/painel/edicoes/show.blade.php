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
            <div class="container">
                <!-- Cabeçalho -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-4" style="color: #011835;">
                        Detalhes da edição
                    </h2>
                    <a href="{{ route('edicoes.index') }}" class="btn" style="border-color:#011835; color:#011835;">Todas as edições</a>
                </div>
    
                <!-- Card com detalhes -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header text-white" style="background-color: #011835;">
                        Informações da Edição
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <strong>Volume:</strong>
                                <p>{{ $edicao->volume }}</p>
                            </div>
                            <div class="col-md-3">
                                <strong>Número:</strong>
                                <p>{{ $edicao->numero }}</p>
                            </div>
                            <div class="col-md-3">
                                <strong>Ano:</strong>
                                <p>{{ $edicao->ano }}</p>
                            </div>
                            <div class="col-md-3">
                                <strong>Data de Publicação:</strong>
                                <p>{{ \Carbon\Carbon::parse($edicao->data_publicacao)->format('d-m-Y') }}</p>
                            </div>
                        </div>
    
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Revista:</strong>
                                <p>{{ $edicao->revista->titulo ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <strong>Criada em:</strong>
                                <p>{{ \Carbon\Carbon::parse($edicao->created_at)->format('d-m-Y H:i') }}</p>
                            </div>
                        </div>
    
                        @if($edicao->capa)
                            <div class="text-center">
                                <strong>Capa da Edição:</strong><br>
                                <img src="{{ asset('imagens/capas/'.$edicao->capa) }}" alt="Capa da edição" class="img-fluid rounded shadow-sm mt-2" style="max-height: 250px;">
                            </div>
                        @endif
                    </div>
                </div>
    
                <!-- Lista de artigos -->
                <div class="card shadow-sm">
                    <div class="card-header text-white" style="background-color: #011835;">
                        Artigos desta edição
                    </div>
    
                    @if($edicao->artigos->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Título</th>
                                        <th>Autores</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($edicao->artigos as $artigo)
                                        <tr>
                                            <td>{{ $artigo->titulo }}</td>
                                            <td>{{ $artigo->autor_nome }}</td>
                                            <td>
                                                @if($artigo->status === 'aceito')
                                                    <span class="badge bg-success">Aprovado</span>
                                                @elseif($artigo->status === 'submetido')
                                                    <span class="badge bg-warning text-dark">Pendente</span>
                                                @else
                                                    <span class="badge bg-warning">Submetido</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">Nenhum artigo foi vinculado a esta edição.</p>
                    @endif
                </div>
            </div>
        </main>
    </div>
@endsection
