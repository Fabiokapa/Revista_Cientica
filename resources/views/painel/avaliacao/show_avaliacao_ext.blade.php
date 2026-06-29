@extends('layouts.app_admin')
@section('admin_detalhes_artigo')

    @include('components.sidebar')
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <div class="main-content">
        @include('components.topbar_app')

        <main class="content-area">
            @include('components.alert')

            <section>
                <div class="container">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h2 class="page-title">Avaliação do Revisor Externo</h2>
                            <p class="page-subtitle">Resultados da avaliação externa</p>
                        </div>
                        <a href="{{ url()->previous() }}" class="btn text-white" style="background-color:#ffbb70;">
                            Voltar
                        </a>
                    </div>

                    @if($avaliacao_revisor)
                    <div class="card shadow rounded">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8 border-end p-4">

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <p class="mb-1 text-muted small text-uppercase">Originalidade</p>
                                            <strong>{{ $avaliacao_revisor->criterio_originalidade }} / 5</strong>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-1 text-muted small text-uppercase">Relevância</p>
                                            <strong>{{ $avaliacao_revisor->criterio_relevancia }} / 5</strong>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <p class="mb-1 text-muted small text-uppercase">Clareza</p>
                                            <strong>{{ $avaliacao_revisor->criterio_clareza }} / 5</strong>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-1 text-muted small text-uppercase">Nota Final</p>
                                            <strong class="fs-5">{{ $avaliacao_revisor->nota_final }} / 15</strong>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <p class="mb-1 text-muted small text-uppercase">Status</p>
                                        <strong>{{ $avaliacao_revisor->status ?? '—' }}</strong>
                                    </div>

                                    <div class="mb-3">
                                        <p class="mb-1 text-muted small text-uppercase">Data da avaliação</p>
                                        <span>{{ $avaliacao_revisor->created_at?->format('d/m/Y') ?? '—' }}</span>
                                    </div>
                                </div>

                                <div class="col-md-4 p-4">
                                    <p class="mb-1 text-muted small text-uppercase">Comentário</p>
                                    <p>{{ $avaliacao_revisor->comentario ?? 'Sem comentário.' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        Ainda não existe avaliação do revisor externo para este artigo.
                    </div>
                    @endif
                </div>
            </section>
        </main>
    </div>
@endsection
