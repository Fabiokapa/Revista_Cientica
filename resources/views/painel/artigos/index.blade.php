@extends('layouts.app_admin')
@section('admin_edicoes')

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
                        <div class="page-header">
                            <h2 class="page-title">Todos os artigos</h2>
                            <p class="page-subtitle">Gerencie os artigos da revista aqui</p>
                        </div>
                        @auth
                            @if (Auth::user()->tipo === 'equipa_tecnica')
                                <a href="{{route('artigos.create')}}" class="btn-custom"><i class="bi bi-plus-circle"></i> Novo volume</a>
                            @endif
                        @endauth
                    </div>
                </div>
        
                <div class="table-responsive">
                    <table id="tabelaArtigos" class="table table-bordered align-middle table-bordered table-striped table-hover">
                        <thead class="table-light">
                        <tr>
                            <th>Titulo</th>
                            <th>Autor </th>
                            <th>Status</th>
                            <th>Acções</th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach ($artigos as $key => $value)
                                <tr>
                                    <td><strong>{{ $value->titulo }}</strong></td>
                                    <td>{{ $value->autor_nome }}</td>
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
                                    <td class="d-flex flex-wrap gap-2">
                                    <!-- Btn modal  editor externo -->
                                    @auth
                                        @if (Auth::user()->tipo === 'editor_chefe')
                                            <button class="btn btn-sm btn-outline-warning"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalRevisorExterno{{ $value->id }}">
                                                    <i class="bi bi-person-plus"></i>
                                            </button>
                                        @endif
                                    @endauth
                                        
                                    <!-- Btn modal  Revisor -->
                                    @auth
                                        @if (Auth::user()->tipo === 'editor_chefe')
                                            <button class="btn btn-sm btn-outline-warning"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalRevisor{{ $value->id }}">
                                                    <i class="bi bi-person-plus"></i>
                                            </button>
                                        @endif
                                    @endauth
                                    
                                    <!-- Btn modal  editor -->
                                    @auth
                                            @if (Auth::user()->tipo === 'editor_chefe')
                                                <button class="btn btn-sm btn-outline-warning"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalEditor{{ $value->id }}">
                                                        <i class="bi bi-person-plus-fill"></i>
                                                </button>
                                            @endif
                                    @endauth
                                    
                                    @auth
                                            @if (Auth::id() === $value->revisor_id || Auth::user()->tipo === 'editor_chefe' || Auth::id() === $value->editor_id || Auth::id() === $value->revisor_externo_id)
                                                <a href="{{ route('artigos.show', $value->id) }}"
                                                   class="btn btn-sm btn-outline-secondary">
                                                   <i class="bi bi-eye"></i>
                                                </a>
                                            @endif
                                    @endauth

                                     @auth
                                        @if (Auth::id() === $value->revisor_id || Auth::user()->tipo === 'editor_chefe' || Auth::id() === $value->editor_id || Auth::id() === $value->revisor_externo_id)
                                            <a href="{{ route('painel.avaliacao.show_avaliacao_ext', $value->id) }}"
                                               class="btn btn-sm btn-outline-secondary">
                                               <i class="bi bi-clipboard-pulse"></i>
                                            </a>
                                        @endif
                                     @endauth

                                     @auth
                                            @if (Auth::id() === $value->editor_id || Auth::user()->tipo === 'editor_chefe')
                                                <a href="{{ route('painel.avaliacao.avaliacao_editor', $value->id) }}"
                                                class="btn btn-sm btn-outline-secondary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            @endif
                                    @endauth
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
                                            <form action="{{ route('artigos.destroy', $value->id) }}" method="POST">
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

                                <!-- Modal Atribuir Revisor Externo -->
                                <div class="modal fade" id="modalRevisorExterno{{ $value->id }}" tabindex="-1" aria-labelledby="editarLabel{{ $value->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title text-white" id="editarLabel{{ $value->id }}">Atribuir Revisor Externo</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>

                                            <form action="{{ route('artigos.atribuirRevisorExterno', $value->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-body">
                                                    <input type="hidden" name="revista_id" value="{{ $value->revisor_externo_id }}">
                                                    <div class="mb-3">
                                                        <label class="form-label">Atribuir Revisor Externo</label>
                                                        <select name="revisor_externo_id" class="form-select">
                                                            <option value="">-Selecione-</option>
                                                            <option value="">indefinido</option>
                                                            @foreach ($revisoresExterno as $revisor)
                                                                <option value="{{ $revisor->id }}">{{ $revisor->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                    <button type="submit" class="btn text-white" style="background-color: #011835">Adicionar</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Revisor -->
                                <div class="modal fade" id="modalRevisor{{ $value->id }}" tabindex="-1" aria-labelledby="editarLabel{{ $value->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title text-white" id="editarLabel{{ $value->id }}">Atribuir editor</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>

                                            <form action="{{ route('artigos.atribuirRevisor', $value->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-body">
                                                    <input type="hidden" name="revista_id" value="{{ $value->revista_id }}">
                                                    <div class="mb-3">
                                                        <label class="form-label">Definir Revisor</label>
                                                        <select name="revisor_id" class="form-select">
                                                            <option value="">-Selecione-</option>
                                                            <option value="">indefinido</option>
                                                            @foreach ($revisores as $revisor)
                                                                <option value="{{ $revisor->id }}">{{ $revisor->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                    <button type="submit" class="btn text-white" style="background-color: #011835">Adicionar</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal editor -->
                                <div class="modal fade" id="modalEditor{{ $value->id }}" tabindex="-1" aria-labelledby="editarLabel{{ $value->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title text-white" id="editarLabel{{ $value->id }}">Atribuir editor</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>

                                            <form action="{{ route('artigos.atribuirEditor', $value->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-body">
                                                    <input type="hidden" name="editor_id" value="{{ $value->revista_id }}">
                                                    <div class="mb-3">
                                                        <label class="form-label">Definir editor</label>
                                                        <select name="editor_id" class="form-select">
                                                            <option value="">-Selecione-</option>
                                                            <option value="">indefinido</option>
                                                            @foreach ($editores as $editor)
                                                                <option value="{{ $editor->id }}">{{ $editor->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                    <button type="submit" class="btn text-white" style="background-color: #011835">Adicionar</button>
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
        </main>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        });
    </script>
@endsection