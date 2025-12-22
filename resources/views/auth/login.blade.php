<!DOCTYPE html>
<html lang="pt-pt">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Vangarda Académia - Entrar</title>
  <link href="/assets/img/LogoApp.png" rel="icon">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">
</head>
<body>
    <main>
        <section class="section" id="container-login">
            <div class="container login-container">
                <div class="card login-card p-4">
                    <h2 class="mb-3 text-center" style="color: #011835">Entrar</h2>
                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        
                        <!-- email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input type="email" class="form-control" id="email" name="email" required autofocus autocomplete="username">
                        </div>

                        <!-- senha -->
                        <div class="mb-3">
                            <label for="senha" class="form-label">Senha</label>
                            <input type="password" class="form-control" id="senha" name="password" required autocomplete="current-password">
                        </div>

                        <button type="submit" class="btn w-100 text-white" style="background-color: #011835">Entrar</button>
                    </form>
                </div>
            </div>
        </section>
    </main>
</body>
</html> 
