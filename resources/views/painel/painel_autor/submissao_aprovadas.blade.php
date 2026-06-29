@extends('layouts.app_admin')
@section('submissao_aprovadas')

    @include('components.sidebar_app')

    <div class="main-content">
        @include('components.topbar')

        <main class="content-area">
            @include('components.alert')

            <section class="section">
                <div class="container painel-container">
                    <h3 class="mb-3" style="color: #011835">Todas as submissões aprovadas</h3>

                    @php $autorAtual = Auth::guard('autor')->user(); @endphp

                    <table class="js-datatable table align-middle table-striped table-hover w-100">
                        <thead class="table-light">
                            <tr>
                                <th data-priority="1">Título</th>
                                <th data-priority="2">Status</th>
                                <th data-priority="3">Data de submissão</th>
                                <th data-priority="1">Acções</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($artigos_aprovado as $value)
                                <tr>
                                    <td><strong>{{ $value->titulo }}</strong></td>
                                    <td>{{ $value->status }}</td>
                                    <td>{{ \Carbon\Carbon::parse($value->created_at)->format('d-m-Y') }}</td>
                                    <td>
                                        @if($autorAtual && empty($value->revisor_id))
                                            <a href="{{ route('painel.painel_autor.editar_sub', $value->id) }}"
                                               class="btn btn-sm btn-outline-primary">Editar</a>

                                            <button class="btn btn-sm btn-outline-danger"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalDeletar{{ $value->id }}">Deletar</button>
                                        @endif

                                        <a href="{{ route('painel.painel_autor.detalhes_submissao', $value->id) }}"
                                           class="btn btn-sm btn-outline-secondary">Visualizar</a>

                                        @if(strtolower($value->status) === 'publicado')
                                            <a href="{{ route('site.artigo', $value->id) }}"
                                               class="btn btn-sm btn-outline-dark" target="_blank">Ver publicado</a>
                                        @endif
                                    </td>
                                </tr>

                                <div class="modal fade" id="modalDeletar{{ $value->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header card-header-dark">
                                                <h5 class="modal-title">Confirmar Exclusão</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Tem a certeza que deseja excluir <strong>{{ $value->titulo }}</strong>?</p>
                                            </div>
                                            <form action="{{ route('deletar_artigo.destroy', $value->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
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
            </section>
        </main>
    </div>
@endsection
