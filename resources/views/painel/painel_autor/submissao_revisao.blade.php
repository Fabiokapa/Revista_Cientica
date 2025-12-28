@extends('layouts.app_admin')
@section('submissao_revisao')

    <!-- Sidebar -->
    @include('components.sidebar_app')
    

    <!-- Main Content -->
    <div class="main-content">
    
        <!-- Topbar -->
        @include('components.topbar')

        
        <br>

        <!-- Alertas -->
        @include('components.alert')

        <main class="content-area">
            <section class="section">
                <div class="container painel-container">
                    <h3 class="mb-3" style="color: #011835">Todas as submissões em revisão</h3>

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table id="meus_artigos" class="table table-bordered align-middle">
                            <thead class="table-light">
                            <tr>
                                <th>Título</th>
                                <th>Status</th>
                                <th>D/ submissão</th>
                                <th>Acções</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach ($artigos as $key => $value)
                                    <tr>
                                        <td><a href="#">{{ $value->titulo }}</a></td>
                                        <td>{{ $value->status }}</td>
                                        <td>{{\carbon\Carbon::parse($value->created_at)->format('d-m-Y') ?? 'N/A'}}</td>
                                            
                                        <!-- Botões -->
                                        <td>
                                            @auth
                                                @if (empty($value->revisor_id))
                                                    <a href="{{ route('painel.painel_autor.editar_sub', $value->id) }}" class="btn btn-sm btn-outline-primary">
                                                        Editar
                                                    </a>
                                                @endif
                                            @endauth
                                            
                                            @auth
                                            @if (empty($value->revisor_id))
                                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalDeletar{{ $value->id }}">
                                                        Deletar
                                                    </button>
                                                @endif
                                            @endauth

                                            <a href="{{ route('painel.painel_autor.editar_submissao', $value->id) }}" class="btn btn-sm btn-outline-secondary">
                                                Fazer revisão
                                            </a>
                                        </td>
                                    </tr>

                                    <!-- Modal Deletar -->
                                    <div class="modal fade" id="modalDeletar{{ $value->id }}" tabindex="-1" aria-labelledby="deletarLabel{{ $value->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content text-white">
                                                <div class="modal-header bg-danger">
                                                    <h5 class="modal-title" id="deletarLabel{{ $value->id }}">Confirmar Exclusão</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Tem certeza que deseja excluir o artigo <strong>{{ $value->titulo }}?</p>
                                                </div>
                                                <form action="{{ route('deletar_artigo.destroy', $value->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                        <button type="submit" class="btn btn-danger">Excluir</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>
    </div>
@endsection