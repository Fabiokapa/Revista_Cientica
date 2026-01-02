<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Vanguarda Académica - Editorial</title>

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
          <h2 class="mb-4" style="color: #ffbb70;">Editorial</h2>
          <p>É com grande satisfação que apresentamos a edição Vol. {{$edicao->volume_numero}}, N. {{$edicao->numero}}, {{$edicao->ano}} da Vanguarda Acadêmica. Nesta edição, reunimos artigos que refletem a diversidade e a excelência da produção acadêmica nacional e internacional.</p>
          <strong><p>Destacamos {{$edicao->destaque}}.</p></strong>
          <p>Agradecemos aos autores, revisores e à equipa editorial pelo empenho e dedicação. Desejamos a todos uma excelente leitura!</p>
          <p class="mt-4"><strong>Dr. {{$editor_chefe->name}}<br>Editor-Chefe</strong></p>
        </div>
      </section>
  </main>
  
  @include('components.footer')

</body>

  <!-- Main JS File -->
  <script src="{{asset('assets/js/main.js')}}"></script>

</html> 