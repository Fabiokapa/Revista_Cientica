<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Vanguarda Académica - Artigo</title>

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
            <h2 class="mb-2 fw-bold" style="color: #ffbb70;">{{ $artigo->titulo }}</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-3">
                        <li class="breadcrumb-item"><a href="{{route('site.index')}}">Início</a></li>
                        <li class="breadcrumb-item"><a href="{{route('site.edicoes')}}">Edições</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Artigo</li>
                    </ol>
                </nav>

                <div>
                    <p ><strong style="color: #011835;">Autores: </strong>{{$artigo->autor_nome}}, {{$artigo->coautores}}</p>
                    <p ><strong style="color: #011835;">Coautores: </strong>{{$artigo->coautores}}</p>
                    <p><strong style="color: #011835;">Datas:</strong> Recebido: {{$artigo->created_at->format('d-m-Y')}} | Aceito: 15/04/2024 | Publicado: {{$artigo->created_at->format('d-m-Y')}}</p>
                </div>

                <div>
                    <h4 style="color: #011835;">Resumo</h4>
                    <p>{{ $artigo->resumo }}</p>
                </div>

                <hr>

                <div>
                    <h4 style="color: #ffbb70;">Introdução</h4>
                    <p style="text-align: justify">{{ $artigo->introducao }}</p>
                </div>

                <hr>

                <div class="conteiner-baixar-artigo">
                    <a href="{{ asset('storage/'.$artigo->artigo_revisado) }}" class="btn" download="" target="_blank"><i class="bi bi-file-earmark-pdf"></i> Baixar PDF</a>
                </div>
            </div>
        </section>
    </main>

    @include('components.footer')

      <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
    
</body>

  <!-- Main JS File -->
  <script src="{{asset('assets/js/main.js')}}"></script>

</html>


