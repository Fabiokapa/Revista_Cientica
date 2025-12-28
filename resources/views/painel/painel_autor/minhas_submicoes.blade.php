@extends('layouts.app_admin')
@section('minhas_submicoes')

    <!-- Sidebar -->
    @include('components.sidebar_app')

    <!-- Main Content -->
    <div class="main-content">
    
        <!-- Topbar -->
        @include('components.topbar')

        <main class="content-area">

            <!-- Alertas -->
            @include('components.alert')

            <section class="section">
                <div class="container painel-container">
                    <h3 class="mb-3" style="color: #011835">Todas as submissões</h3>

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
                                @foreach ($artigos_autor as $key => $value)
                                    <tr>
                                        <td><a href="#">{{ $value->titulo }}</a></td>
                                        <td>
                                            @switch(strtolower($value->status))
                                                @case('aprovado')
                                                    <span class="badge bg-success status-badge">{{ ucfirst($value->status) }}</span>
                                                @break
    
                                                @case('rejeitado')
                                                    <span class="badge bg-danger status-badge">{{ ucfirst($value->status) }}</span>
                                                @break
    
                                                @case('revisão')
                                                    <span class="badge bg-info status-badge">{{ ucfirst($value->status) }}</span>
                                                @break
    
                                                @case('avaliação')
                                                    <span class="badge bg-primary status-badge">{{ ucfirst($value->status) }}</span>
                                                @break
    
                                                @case('submetido')
                                                    <span class="badge bg-warning status-badge">{{ ucfirst($value->status) }}</span>
                                                @break
    
                                                @default
                                                    <span class="badge bg-secondary status-badge">{{ ucfirst($value->status ?? 'Indefinido') }}</span>
                                                    
                                            @endswitch
                                        </td>
                                        <td>{{\carbon\Carbon::parse($value->created_at)->format('d-m-Y') ?? 'N/A'}}</td>
                                        <td class="d-flex gap-2 flex-wrap">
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

                                            <a href="{{ route('painel.painel_autor.detalhes_submissao', $value->id) }}" class="btn btn-sm btn-outline-secondary">
                                                Visualizar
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