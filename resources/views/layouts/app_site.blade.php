<!DOCTYPE html>
<html lang="pt-pt">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Vanguarda Académica</title>
  <meta name="keywords" content="">  
    <meta name="description" content="Revista científica angolana dedicada à pesquisa académica, inovação e conhecimento.">
 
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

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{asset('/assets/css/main.css')}}" rel="stylesheet">
</head>

<body class="index-page">

   @include('components.header')

    @yield('content')
    @yield('edicoes')
    @yield('edicao')
    @yield('equipa_editoral')
    @yield('sobre_revista')
    @yield('normas_autores')
    @yield('contacto')
    @yield('dashboard')
    @yield('artigoss')
    @yield('metricas')
    @yield('policia_acesso_aberto_direito')

    @include('components.footer')

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const links = document.querySelectorAll("#navmenu a");
        const path = window.location.pathname;
        links.forEach(link => {
            if (link.getAttribute("href") === path.split("/").pop()) {
              link.classList.add("active");
            }
        });
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form:not([data-no-loading])').forEach(function (form) {
        form.addEventListener('submit', function () {
            const btn = form.querySelector('[type="submit"]:not([data-no-loading])');
            if (!btn || btn.disabled) return;

            const originalHtml  = btn.innerHTML;
            const originalWidth = btn.getBoundingClientRect().width;

            btn.style.minWidth  = originalWidth + 'px';
            btn.disabled        = true;
            btn.innerHTML       =
                '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>'
                + '<span>A processar…</span>';

            window.addEventListener('pageshow', function () {
                btn.disabled  = false;
                btn.innerHTML = originalHtml;
                btn.style.minWidth = '';
            }, { once: true });
        });
    });
});
</script>

</html>