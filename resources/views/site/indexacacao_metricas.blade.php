@extends('layouts.app_site')
@section('metricas')
  <main class="main">
        <section class="section">
            <div class="container">
                <h2 class="mb-4" style="color:#ffbb70;">Indexação e Métricas</h2>

                <p class="d-flex flex-wrap gap-2 mb-4">
                    @forelse ($indexadores as $indexador)
                        <span class="badge bg-warning text-white badge-indexador fs-6">{{ $indexador->nome }}</span>
                    @empty
                        <span class="text-muted">Sem indexadores registados.</span>
                    @endforelse
                </p>

                <div class="row mb-4 g-3">
                    <div class="col-6 col-md-3">
                        <div class="metric-box">
                            <h3>{{ number_format($totalAcessos, 0, ',', '.') }}</h3>
                            <p>Acessos totais</p>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="metric-box">
                            <h3>{{ number_format($totalDownloads, 0, ',', '.') }}</h3>
                            <p>Downloads de PDF</p>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="metric-box">
                            <h3>{{ number_format($totalCitacoes, 0, ',', '.') }}</h3>
                            <p>Citações registadas</p>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="metric-box">
                            <h3>{{ number_format($fatorImpacto, 2, ',', '.') }}</h3>
                            <p>Fator de Impacto (2 anos)</p>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-6">
                        <div class="metric-box">
                            <h3>{{ number_format($artigosPublicados, 0, ',', '.') }}</h3>
                            <p>Artigos publicados</p>
                        </div>
                    </div>
                </div>

                <h4 class="mt-4">Evolução de Acessos e Downloads (últimos 30 dias)</h4>
                @if ($grafico['labels']->isNotEmpty())
                    <div class="card shadow-sm p-3 mb-5">
                        <canvas id="grafico-evolucao" height="120"></canvas>
                    </div>
                @else
                    <p class="text-muted">Sem dados históricos suficientes. O gráfico aparecerá assim que existirem snapshots diários.</p>
                @endif
            </div>
        </section>
  </main>

  @if ($grafico['labels']->isNotEmpty())
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <script>
    (function () {
        const ctx = document.getElementById('grafico-evolucao');
        if (!ctx) return;

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($grafico['labels']),
                datasets: [
                    {
                        label: 'Acessos',
                        data: @json($grafico['acessos']),
                        borderColor: '#011835',
                        backgroundColor: 'rgba(1, 24, 53, 0.1)',
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'Downloads',
                        data: @json($grafico['downloads']),
                        borderColor: '#ffbb70',
                        backgroundColor: 'rgba(255, 187, 112, 0.15)',
                        tension: 0.3,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } },
                scales: { y: { beginAtZero: true } }
            }
        });
    })();
  </script>
  @endif
@endsection
