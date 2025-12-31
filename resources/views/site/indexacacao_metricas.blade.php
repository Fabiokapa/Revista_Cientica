@extends('layouts.app_site')
@section('metricas')
  <main class="main">
        <section class="section">
            <div class="container">
                <h2 class="mb-4">Indexação e Métricas</h2>
                <p>
                    <span class="badge bg-success badge-indexador">Latindex</span>
                    <span class="badge bg-primary badge-indexador">DOAJ</span>
                    <span class="badge bg-warning text-dark badge-indexador">Google Scholar</span>
                    <span class="badge bg-info text-dark badge-indexador">Redalyc</span>
                    <span class="badge bg-secondary badge-indexador">ROAD</span>
                    <span class="badge bg-danger badge-indexador">CrossRef</span>
                    <span class="badge bg-danger badge-indexador">Angoindex</span>
                </p>
                <h4 class="mt-4">Métricas da Revista</h4>
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="metric-box">
                        <h3>12.500</h3>
                        <p>Acessos em 2024</p>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="metric-box">
                        <h3>3.200</h3>
                        <p>Downloads de PDF</p>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="metric-box">
                        <h3>1.150</h3>
                        <p>Citações (Google Scholar)</p>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="metric-box">
                        <h3>2.8</h3>
                        <p>Fator de Impacto (simulado)</p>
                        </div>
                    </div>
                </div>
                <h4 class="mt-4">Gráfico de Evolução de Acessos</h4>
            </div>
        </section>
  </main>

    <br/>
    <br/>
    <br/>
    <br/>
    <br/>
    <br/>
    <br/>
    <br/>

@endsection