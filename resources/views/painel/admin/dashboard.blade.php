@extends('layouts.app_admin')
@section('dashboard')

    @include('components.sidebar')

    {{-- Overlay para fechar sidebar em mobile --}}
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <div class="main-content">
        @include('components.topbar_app')

        <main class="content-area">
            @include('components.alert')

            <div class="container">
                <div class="page-header-row">
                    <div>
                        <h2 class="page-title">Dashboard</h2>
                        <p class="page-subtitle">Visão geral da revista — {{ now()->translatedFormat('d \d\e F \d\e Y') }}</p>
                    </div>
                </div>

                {{-- Stat Cards --}}
                <div class="row g-3 mb-4">
                    <div class="col-6 col-lg-3">
                        <div class="stat-card stat-card-blue">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="stat-label">Total de Artigos</p>
                                    <h3 class="stat-number">{{ $total_artigo ?? 0 }}</h3>
                                </div>
                                <div class="stat-icon-box">
                                    <i class="bi bi-file-earmark-text"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-lg-3">
                        <div class="stat-card stat-card-green">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="stat-label">Total de Autores</p>
                                    <h3 class="stat-number">{{ $total_autor ?? 0 }}</h3>
                                </div>
                                <div class="stat-icon-box">
                                    <i class="bi bi-people"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-lg-3">
                        <div class="stat-card stat-card-gold">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="stat-label">Total de Revisores</p>
                                    <h3 class="stat-number">{{ $total_revisor ?? 0 }}</h3>
                                </div>
                                <div class="stat-icon-box">
                                    <i class="bi bi-clipboard-check"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-lg-3">
                        <div class="stat-card stat-card-red">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="stat-label">Total de Editores</p>
                                    <h3 class="stat-number">{{ $total_editor ?? 0 }}</h3>
                                </div>
                                <div class="stat-icon-box">
                                    <i class="bi bi-pencil-square"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Gráfico --}}
                <div class="chart-card">
                    <p class="chart-card-title">
                        <i class="bi bi-bar-chart-line"></i>
                        Evolução Mensal — {{ date('Y') }}
                    </p>
                    <canvas id="graficoLinha" height="120"></canvas>
                </div>
            </div>
        </main>
    </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('graficoLinha').getContext('2d'), {
    type: 'line',
    data: {
        labels: ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'],
        datasets: [
            {
                label: 'Artigos',
                data: {!! json_encode($dadosArtigos) !!},
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13,110,253,.15)',
                tension: 0.3, fill: true
            },
            {
                label: 'Autores',
                data: {!! json_encode($dadosAutores) !!},
                borderColor: '#198754',
                backgroundColor: 'rgba(25,135,84,.15)',
                tension: 0.3, fill: true
            },
            {
                label: 'Revisores',
                data: {!! json_encode($dadosRevisores) !!},
                borderColor: '#ffc107',
                backgroundColor: 'rgba(255,193,7,.15)',
                tension: 0.3, fill: true
            },
            {
                label: 'Edições',
                data: {!! json_encode($dadosEdicoes) !!},
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220,53,69,.15)',
                tension: 0.3, fill: true
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { color:'#adb5bd', padding:20, font:{size:12} }
            },
            tooltip: { mode:'index', intersect:false }
        },
        interaction: { mode:'nearest', axis:'x', intersect:false },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { precision:0, color:'#adb5bd' },
                grid:  { color:'rgba(255,255,255,.07)' },
                border:{ color:'rgba(255,255,255,.1)' }
            },
            x: {
                ticks: { color:'#adb5bd' },
                grid:  { color:'rgba(255,255,255,.07)' },
                border:{ color:'rgba(255,255,255,.1)' }
            }
        }
    }
});
</script>
@endpush
