<!doctype html>
<html lang="pt-pt">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Entrar - Vanguarda Académica</title>
  <link href="/assets/img/LogoApp.png" rel="icon">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">
  <style>
    html, body {
      height: 100%;
      margin: 0;
      background-color: #f4f6fb;
    }

    .auth-wrapper {
      height: 100%;
      display: flex;
      flex-direction: row;
    }

    /*imagem */
    .auth-image {
      flex: 1;
      background-image: url('/assets/img/aut_entrar.png'); /* Troque para sua imagem */
      background-size: cover;
      background-position: center;
    }

    /*formulário */
    .auth-form {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      background: #fff;
      padding: 40px;
    }

    .auth-card {
      width: 100%;
      max-width: 400px;
    }

    .form-control:focus {
      border-color: #0d6efd;
      box-shadow: 0 0 0 4px rgba(13,110,253,0.08);
    }

    @media (max-width: 768px) {
      .auth-wrapper {
        flex-direction: column;
      }
      .auth-image {
        height: 200px;
        flex: none;
      }
    }
  </style>
</head>
<body>
  <div class="auth-wrapper">
    <!--imagem -->
    <div class="auth-image">
         <div class="p-5">  
              <a href="{{route('site.index')}}"><i class="bi bi-arrow-left text-white"></i></a>
         </div>
    </div>

    <!-- formulário -->
    <div class="auth-form">
        <div class="auth-card">
              <h2 class="mb-3" style="color: #011835;">Acesso do autor</h2>

              @if (session('success'))
                  <div class="alert alert-success">{{ session('success') }}</div>
              @endif
            
              @if (session('error'))
                  <div class="alert alert-danger">{{ session('error') }}</div>
              @endif
              
              <!-- Erros -->
              @if ($errors->any())
                <div class="alert alert-warning">
                    @foreach ($errors->all() as $erro)
                      <p>{{ $erro }}</p>
                    @endforeach
                </div>
              @endif

              <form action="{{ route('login.submit') }}" method="post" autocomplete="off">
                  @csrf

                  <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" required autofocus autocomplete="username">
                  </div>

                  <div class="mb-3">
                    <label for="password" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
                  </div>

                  <button type="submit" class="btn w-100 text-white" style="background-color: #011835">Entrar</button>
              </form>

              <div class="mt-3 text-center d-flex flex-column gap-3">
                  @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                        {{ __('Esqueceu a senha?') }}
                    </a>
                  @endif
                    <a href="{{ route('site.autor') }}">Criar uma conta?</a>
              </div>
        </div>
    </div>
  </div>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
