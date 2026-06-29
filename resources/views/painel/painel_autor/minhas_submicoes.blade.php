@extends('layouts.app_admin')
@section('minhas_submicoes')

    <!-- Sidebar -->
    @include('components.sidebar_app')

    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        @include('components.topbar')

        <main class="content-area">
            @include('components.alert')

            <div class="container py-3">

                <!-- Page Header -->
                <div class="page-header-row">
                    <div>
                        <h2 class="page-title">As minhas submissões</h2>
                        <p class="page-subtitle">
                            Acompanhe o estado dos seus artigos submetidos
                            @if($artigos_autor->count() > 0)
                                &nbsp;·&nbsp;
                                <span class="badge bg-secondary" style="font-size:.75rem;">
                                    {{ $artigos_autor->count() }} artigo{{ $artigos_autor->count() !== 1 ? 's' : '' }}
                                </span>
                            @endif
                        </p>
                    </div>
                    <a href="{{ route('painel.painel_autor.submissao') }}" class="btn-custom">
                        <i class="bi bi-plus-lg"></i> Nova submissão
                    </a>
                </div>

                {{-- Lista de submissões --}}
                @forelse($artigos_autor as $artigo)

                    @php
                        $statusMap = [
                            'submetido'  => ['bg' => 'warning',  'text' => 'dark',  'icon' => 'bi-hourglass-split', 'label' => 'Submetido',   'desc' => 'Aguarda análise editorial.'],
                            'aprovado'   => ['bg' => 'success',  'text' => 'white', 'icon' => 'bi-check-circle',    'label' => 'Aprovado',    'desc' => 'Aprovado para edição.'],
                            'rejeitado'  => ['bg' => 'danger',   'text' => 'white', 'icon' => 'bi-x-circle',        'label' => 'Rejeitado',   'desc' => 'Não foi aprovado nesta edição.'],
                            'revisão'    => ['bg' => 'info',     'text' => 'white', 'icon' => 'bi-arrow-repeat',    'label' => 'Em revisão',  'desc' => 'Requer revisão antes de avançar.'],
                            'editado'    => ['bg' => 'primary',  'text' => 'white', 'icon' => 'bi-pencil-square',   'label' => 'Em edição',   'desc' => 'Em processo de edição final.'],
                            'aceito'     => ['bg' => 'success',  'text' => 'white', 'icon' => 'bi-trophy',          'label' => 'Aceite',      'desc' => 'Aceite para publicação.'],
                            'publicado'  => ['bg' => 'dark',     'text' => 'white', 'icon' => 'bi-globe2',          'label' => 'Publicado',   'desc' => 'Disponível ao público.'],
                        ];
                        $s = $statusMap[strtolower($artigo->status)]
                            ?? ['bg' => 'secondary', 'text' => 'white', 'icon' => 'bi-dash-circle', 'label' => ucfirst($artigo->status ?? '—'), 'desc' => ''];
                        $podeEditar = empty($artigo->revisor_id);
                    @endphp

                    <div class="card border-0 shadow-sm rounded-3 mb-3">
                        <div class="card-body p-3 p-md-4">

                            {{-- Título + Badge --}}
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <h6 class="fw-bold mb-0 text-dark lh-sm" style="font-size:1rem;">
                                    {{ $artigo->titulo }}
                                </h6>
                                <span class="badge bg-{{ $s['bg'] }} text-{{ $s['text'] }} d-flex align-items-center gap-1 flex-shrink-0"
                                      style="font-size:.78rem;padding:.45em .75em;white-space:nowrap;">
                                    <i class="bi {{ $s['icon'] }}"></i>
                                    {{ $s['label'] }}
                                </span>
                            </div>

                            {{-- Metadados --}}
                            <div class="d-flex flex-wrap gap-3 mb-3" style="font-size:.82rem;color:#6c757d;">
                                @if($artigo->area)
                                    <span><i class="bi bi-tag me-1"></i>{{ $artigo->area }}</span>
                                @endif
                                <span><i class="bi bi-calendar3 me-1"></i>{{ $artigo->created_at->format('d/m/Y') }}</span>
                                @if($s['desc'])
                                    <span class="text-{{ $s['bg'] === 'warning' ? 'warning' : $s['bg'] }}">
                                        <i class="bi bi-info-circle me-1"></i>{{ $s['desc'] }}
                                    </span>
                                @endif
                            </div>

                            {{-- Alerta de revisão --}}
                            @if(strtolower($artigo->status) === 'revisão')
                                <div class="alert alert-info d-flex align-items-center gap-2 py-2 px-3 mb-3"
                                     style="font-size:.83rem;border-radius:8px;">
                                    <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                                    <span>O seu artigo requer revisão. Por favor submeta uma versão actualizada.</span>
                                </div>
                            @endif

                            {{-- Acções --}}
                            <div class="d-flex gap-2 flex-wrap">
                                @if($podeEditar)
                                    <a href="{{ route('painel.painel_autor.editar_sub', $artigo->id) }}"
                                       class="btn btn-sm btn-outline-primary flex-fill"
                                       style="min-width:80px;">
                                        <i class="bi bi-pencil me-1"></i> Editar
                                    </a>
                                    <button class="btn btn-sm btn-outline-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalDeletar{{ $artigo->id }}"
                                            style="min-width:44px;">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @endif
                                <a href="{{ route('painel.painel_autor.detalhes_submissao', $artigo->id) }}"
                                   class="btn btn-sm btn-outline-secondary flex-fill"
                                   style="min-width:80px;">
                                    <i class="bi bi-eye me-1"></i> Ver detalhes
                                </a>
                                @if(strtolower($artigo->status) === 'publicado')
                                    <a href="{{ route('site.artigo', $artigo->id) }}"
                                       class="btn btn-sm btn-outline-dark flex-fill"
                                       target="_blank"
                                       style="min-width:80px;">
                                        <i class="bi bi-globe2 me-1"></i> Ver publicado
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Modal Deletar --}}
                    <div class="modal fade" id="modalDeletar{{ $artigo->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header card-header-dark">
                                    <h5 class="modal-title">Confirmar exclusão</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="mb-1">Tem a certeza que deseja excluir o seguinte artigo?</p>
                                    <p class="fw-bold text-dark mb-0">"{{ $artigo->titulo }}"</p>
                                    <p class="text-muted mt-2 mb-0" style="font-size:.85rem;">
                                        Esta acção é irreversível e não poderá ser desfeita.
                                    </p>
                                </div>
                                <form action="{{ route('deletar_artigo.destroy', $artigo->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-danger">
                                            <i class="bi bi-trash me-1"></i> Excluir
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                @empty
                    {{-- Estado vazio --}}
                    <div class="text-center py-5 px-3">
                        <i class="bi bi-file-earmark-x" style="font-size:4rem;color:#dee2e6;"></i>
                        <h5 class="mt-3 text-muted fw-normal">Ainda não tem submissões</h5>
                        <p class="text-muted mb-4" style="font-size:.9rem;">
                            Submeta o seu primeiro artigo científico para a Vanguarda Académica.
                        </p>
                        <a href="{{ route('painel.painel_autor.submissao') }}" class="btn-custom">
                            <i class="bi bi-plus-lg me-1"></i> Submeter artigo
                        </a>
                    </div>
                @endforelse

            </div>
        </main>
    </div>
@endsection
