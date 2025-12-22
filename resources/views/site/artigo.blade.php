<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Vanguarda Académia - Artigo</title>
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">

 <!-- Favicons -->
 <link href="/assets/img/LogoApp.png" rel="icon">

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

                <div>
                    <h4 style="color: #011835;">Palavras-chave</h4>
                    <p>{{ $artigo->palavras }}</p>
                </div>

                <div>
                    <h4 style="color: #011835;">Keywords</h4>
                    <p>{{ $artigo->keywords ?? '' }}</p>
                </div>

                <hr>

                <div>
                    <h4 style="color: #ffbb70;">Introdução</h4>
                    <p>{{ $artigo->introducao }}</p>
                </div>
                
                <div>
                    <h4 style="color: #ffbb70;">Métodos</h4>
                    <p>{{ $artigo->metodos }}</p>
                </div>
                
                <div>
                    <h4 style="color: #ffbb70;">Resultados</h4>
                    <p>{{ $artigo->resultados }}</p>
                </div>

                <div>
                    <h4 style="color: #ffbb70;">Discussão</h4>
                    <p>{{ $artigo->discussao }}</p>
                </div>

                <div>
                    <h4 style="color: #ffbb70;">Considerações finais</h4>
                    <p>{{ $artigo->consideracoes }}</p>
                </div>

                <div>
                    <h4 style="color: #ffbb70;">Agradecimentos</h4>
                    <p>{{ $artigo->agradecimentos }}</p>
                </div>

                <div>
                    <h4 style="color: #ffbb70;">Referências</h4>
                    <ul>
                        <li>Silva JA, Souza CP. Título do artigo. Revista Científica. 2024;5(2):123-130.
                            https://doi.org/10.1234/rc.v5n2.2024.001</li>
                        <li>Oliveira M, Lima A. Outro artigo relevante. Revista de Pesquisas. 2023;4(1):45-50.</li>
                    </ul>
                </div>

                <div class="conteiner-baixar-artigo">
                    <a href="{{ asset('storage/'.$artigo->artigo_revisado) }}" class="btn" download="" target="_blank"><i class="bi bi-file-earmark-pdf"></i> Baixar PDF</a>
                </div>
            </div>
        </section>
    </main>

    @include('components.footer')
</body>
</html>