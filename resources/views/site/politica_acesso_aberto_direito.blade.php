<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Vanguarda Academia - Acesso Aberto e Direitos Autorais</title>
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
</head>
<body>

  @include('components.header')

  <main class="main">
      <section class="section">
        <div class="container">
          <h2 class="mb-4">Política de Acesso Aberto e Direitos Autorais</h2>
          <h4>Acesso Aberto</h4>
          <p>Todos os artigos publicados na <strong>Revista Científica</strong> estão disponíveis em acesso aberto, sem custos para autores ou leitores. O conteúdo pode ser lido, baixado, copiado, distribuído, impresso, pesquisado ou utilizado para qualquer finalidade legal, desde que citada a fonte original.</p>
          <h4>Licença Creative Commons</h4>
          <p>Os artigos são licenciados sob a licença <a href="https://creativecommons.org/licenses/by/4.0/deed.pt_BR" target="_blank">Creative Commons Atribuição 4.0 Internacional (CC BY 4.0)</a>. Isso permite o compartilhamento e adaptação do conteúdo, desde que seja dada a devida atribuição aos autores e à revista.</p>
          <p><img src="https://mirrors.creativecommons.org/presskit/buttons/88x31/png/by.png" alt="CC BY 4.0"></p>
          <h4>Direitos dos Autores</h4>
          <ul>
            <li>Os autores mantêm os direitos autorais sobre seus trabalhos.</li>
            <li>É permitido o depósito em repositórios institucionais e pessoais.</li>
            <li>Os autores podem divulgar e compartilhar seus artigos livremente.</li>
          </ul>
          <h4>Política de Reuso</h4>
          <p>O reuso do conteúdo é incentivado, desde que respeitada a atribuição e não haja restrições legais adicionais.</p>
          <h4>Boas Práticas de Publicação</h4>
          <ul>
            <li>Transparência na autoria e financiamento.</li>
            <li>Combate ao plágio e à má conduta científica.</li>
            <li>Respeito à ética em pesquisa e publicação.</li>
          </ul>
        </div>
      </section>
  </main>

  @include('components.footer')

</body>
</html> 