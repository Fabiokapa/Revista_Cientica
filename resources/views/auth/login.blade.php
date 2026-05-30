<!DOCTYPE html>
<html lang="pt-pt">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Vangarda Académia - Entrar</title>
  <link href="{{ asset('assets/img/LogoApp.png') }}" rel="icon">
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
</head>
<body>
    <main>
        <section class="section" id="container-login">
            <div class="container login-container">
                <div class="card login-card p-4">
                    <h2 class="mb-3 text-center" style="color: #011835">Entrar</h2>
                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email"
                                   value="{{ old('email') }}"
                                   required autofocus autocomplete="username">
                        </div>

                        <!-- senha -->
                        <div class="mb-3">
                            <label for="senha" class="form-label">Senha</label>
                            <input type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   id="senha" name="password"
                                   required autocomplete="current-password">
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Manter sessão iniciada</label>
                        </div>

                        <button type="submit" class="btn w-100 text-white" style="background-color: #011835">Entrar</button>

                        @if (Route::has('password.request'))
                            <div class="text-center mt-3">
                                <a href="{{ route('password.request') }}" class="text-decoration-none">Esqueci a senha</a>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
