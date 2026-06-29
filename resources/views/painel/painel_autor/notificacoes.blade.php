@extends('layouts.app_admin')
@section('minhas_submicoes')

    @include('components.sidebar_app')

    <div class="main-content">
        @include('components.topbar')

        <main class="content-area">
            @include('components.alert')

            <div class="container py-3">

                <div class="page-header-row mb-4">
                    <div>
                        <h2 class="page-title">Notificações</h2>
                        <p class="page-subtitle">
                            Todas as suas notificações
                            @if($notificacoes->total() > 0)
                                &nbsp;·&nbsp;
                                <span class="badge bg-secondary" style="font-size:.75rem;">
                                    {{ $notificacoes->total() }}
                                </span>
                            @endif
                        </p>
                    </div>
                    @php $autor = Auth::guard('autor')->user(); @endphp
                    @if($autor && $autor->unreadNotifications->count() > 0)
                        <form action="{{ route('autor.notificacoes.lerTodas') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-check2-all me-1"></i> Marcar todas como lidas
                            </button>
                        </form>
                    @endif
                </div>

                @forelse($notificacoes as $notificacao)
                    @php
                        $isUnread = is_null($notificacao->read_at);
                        $titulo   = $notificacao->data['titulo']   ?? 'Notificação';
                        $mensagem = $notificacao->data['mensagem'] ?? '';
                        $link     = $notificacao->data['link']     ?? null;
                    @endphp

                    <div class="card border-0 shadow-sm rounded-3 mb-2 {{ $isUnread ? 'border-start border-4 border-warning' : '' }}"
                         style="{{ $isUnread ? 'border-left:4px solid #ffbb70!important;' : '' }}">
                        <div class="card-body p-3 d-flex align-items-start gap-3">

                            <div class="flex-shrink-0 pt-1">
                                @if($isUnread)
                                    <span class="badge rounded-pill bg-warning text-dark" style="font-size:.7rem;">Nova</span>
                                @else
                                    <i class="bi bi-check2-circle text-muted" style="font-size:1.1rem;"></i>
                                @endif
                            </div>

                            <div class="flex-grow-1 min-width-0">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <h6 class="mb-1 fw-{{ $isUnread ? 'bold' : 'normal' }} text-dark" style="font-size:.9rem;">
                                        {{ $titulo }}
                                    </h6>
                                    <small class="text-muted flex-shrink-0" style="font-size:.75rem;">
                                        {{ $notificacao->created_at->diffForHumans() }}
                                    </small>
                                </div>
                                <p class="mb-2 text-muted" style="font-size:.83rem;">{{ $mensagem }}</p>
                                @if($link)
                                    <a href="{{ route('autor.notificacoes.ler', $notificacao->id) }}"
                                       class="btn btn-sm btn-outline-primary" style="font-size:.8rem;">
                                        <i class="bi bi-arrow-right me-1"></i> Ver
                                    </a>
                                @elseif($isUnread)
                                    <a href="{{ route('autor.notificacoes.ler', $notificacao->id) }}"
                                       class="btn btn-sm btn-outline-secondary" style="font-size:.8rem;">
                                        <i class="bi bi-check me-1"></i> Marcar como lida
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="bi bi-bell-slash" style="font-size:4rem;color:#dee2e6;"></i>
                        <h5 class="mt-3 text-muted fw-normal">Sem notificações</h5>
                        <p class="text-muted" style="font-size:.9rem;">Não tem notificações de momento.</p>
                    </div>
                @endforelse

                <div class="mt-3 d-flex justify-content-center">
                    {{ $notificacoes->links() }}
                </div>

            </div>
        </main>
    </div>
@endsection
