@extends('layouts.app_admin')
@section('submissao_rejeitadas')

    @include('components.sidebar_app')

    <div class="main-content">
        @include('components.topbar')

        <main class="content-area">
            @include('components.alert')

            <section class="section">
                <div class="container painel-container">
                    <h3 class="mb-3" style="color: #011835">Todas as submissões rejeitadas</h3>

                    <table class="js-datatable table align-middle table-striped table-hover w-100">
                        <thead class="table-light">
                            <tr>
                                <th data-priority="1">Título</th>
                                <th data-priority="2">Status</th>
                                <th data-priority="3">Revisor</th>
                                <th data-priority="3">Data submissão</th>
                                <th data-priority="1">Acções</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($artigos_rejeitados as $value)
                                <tr>
                                    <td><strong>{{ $value->titulo }}</strong></td>
                                    <td>{{ $value->status }}</td>
                                    <td>{{ $value->revisor->name ?? 'Não atribuído' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($value->created_at)->format('d-m-Y') }}</td>
                                    <td>
                                        <a href="{{ route('painel.painel_autor.detalhes_submissao', $value->id) }}"
                                           class="btn btn-sm btn-outline-secondary">Ver detalhes</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
@endsection
