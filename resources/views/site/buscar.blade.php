<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Vanguarda Académica - Busca Avançada</title>

    <!-- Favicons -->
    <link href="/assets/img/logo_VA.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:ital,wght@0,300..900;1,300..900&display=swap"
    rel="stylesheet">

    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
</head>
<body>

    @include('components.header')

    <main class="main">
        <section class="section">
            <div class="container">
                <h2 class="mb-4" style="color: #ffbb70;">Busca Avançada de Artigos</h2>

                <form class="row g-3 mb-5" method="get" action="{{ route('site.buscar') }}">
                    <div class="col-md-4">
                        <label class="form-label">Título</label>
                        <input type="text" class="form-control" name="titulo" value="{{ request('titulo') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Autor</label>
                        <input type="text" class="form-control" name="autor" value="{{ request('autor') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Palavra-chave</label>
                        <input type="text" class="form-control" name="palavra" value="{{ request('palavras') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Ano</label>
                        <input type="number" class="form-control" name="ano" min="2000" max="2100" value="{{ request('ano') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Volume</label>
                        <input type="number" class="form-control" name="volume" value="{{ request('volume') }}">
                    </div>

                    <div class="col-md-4 align-self-end">
                        <button type="submit" class="btn w-100 text-white" style="background-color: #011835;"><i class="bi bi-search"></i> Buscar</button>
                    </div>
                </form>

                <h4 id="resultados" class="mb-3" style="color: #ffbb70;">Resultados da Busca</h4>

                <div class="row g-4">
                    @forelse($artigos as $artigo)
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $artigo->titulo }}</h5>  
                                    @if($artigo->edicao)
                                        <p class="card-text">
                                            <strong>Ano:</strong> {{ $artigo->edicao->ano }} | 
                                            <strong>Vol.:</strong> {{ $artigo->edicao->volume_numero }} | 
                                            <strong>Nº:</strong> {{ $artigo->edicao->numero }}
                                        </p>
                                    @endif
                                    
                                    <a href="{{ route('site.artigo', $artigo->id) }}" 
                                    class="btn" style="background: #011835; color: #fff;">Acessar Artigo</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p>Nenhum artigo encontrado.</p>
                    @endforelse
                </div>
                
                <div class="mt-3">
                    {{ $artigos->links() }}
                </div>
                

            </div>
        </section>
    </main>

</body>

  <!-- Main JS File -->
  <script src="{{asset('assets/js/main.js')}}"></script>

</html> 