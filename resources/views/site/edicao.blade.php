<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Vanguarda Academia - Edição</title>
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
</head>
<body>

  @include('components.header')
  
  <main class="main">
    <section class="section">
        <div class="container conteiner-edicoes">
          
          <!-- Informações da Edição -->
          <div class="text-center mb-5">
              <img src="{{ asset('imagens/capas/'.$edicao->capa) }}" class="img-fluid rounded mb-3 shadow-sm" alt="Capa da Edição {{ $edicao->numero }}" 
                   style="max-height: 280px;">

              <h2 style="color: #ffbb70;">
                Vol. {{ $edicao->id }}, N. {{ $edicao->numero }}, {{ $edicao->ano }}
              </h2>
              <p class="text-muted">Artigos publicados nesta edição da revista.</p>
          </div>

          <!-- Lista de Artigos -->
          <div class="row g-4">
                @foreach($edicao->artigos as $artigo)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            
                            <h5 class="card-title">{{ $artigo->titulo }}</h5>
                            <p class="card-text">
                                <strong>Autores:</strong> {{ $artigo->autores ?? 'Não informado' }}
                            </p>
                            <p class="card-text small text-muted">
                                {{ Str::limit($artigo->resumo, 120) }}
                            </p>

                            <div class="mt-auto">
                                <!-- Botão para ver os detalhes do artigo -->
                                <a href="{{ url('artigo/'.$artigo->id) }}" class="btn btn-sm text-white me-2" style="background:#011835;">
                                    <i class="bi bi-eye"></i> Ver detalhes
                                </a>
                                
                                <!----- Botão para baixar o PDF do artigo ----->
                                @if($artigo->artigo_revisado)
                                    <a href="{{ asset('storage/'.$artigo->artigo_revisado) }}" class="btn btn-sm btn-outline-success"  download>
                                        <i class="bi bi-download"></i> Baixar PDF
                                    </a>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>
                @endforeach
          </div>

        </div>
    </section>
  </main>

  @include('components.footer')
</body>
</html>
