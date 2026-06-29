<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vanguarda Académica — Recuperar senha</title>
    <link href="{{ asset('assets/img/logo_VA.png') }}" rel="icon">
    <!-- Red Hat Display — mesma fonte da aplicação -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            font-family: 'Red Hat Display', sans-serif;
            background: #f0f2f5;
        }

        .login-brand {
            width: 40%;
            background: #011835;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 48px 40px;
            text-align: center;
        }

        .login-brand img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            margin-bottom: 24px;
        }

        .login-brand h1 {
            color: #ffbb70;
            font-size: 1.6rem;
            font-weight: 700;
            margin: 0 0 8px;
            font-family: 'Red Hat Display', sans-serif;
        }

        .login-brand p.tagline {
            color: #7fa3c8;
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 0 0 32px;
        }

        .btn-site {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 24px;
            border: 1.5px solid #ffbb70;
            border-radius: 6px;
            color: #ffbb70;
            text-decoration: none;
            font-size: .875rem;
            font-weight: 600;
            transition: background .2s, color .2s;
        }

        .btn-site:hover { background: #ffbb70; color: #011835; }

        .login-form-wrap {
            width: 60%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 32px;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
        }

        .login-box h2 {
            color: #011835;
            font-size: 1.6rem;
            font-weight: 700;
            margin: 0 0 6px;
            font-family: 'Red Hat Display', sans-serif;
        }

        .login-box p.sub {
            color: #6c757d;
            font-size: .9rem;
            margin: 0 0 28px;
            line-height: 1.6;
        }

        .form-label {
            font-size: .875rem;
            font-weight: 600;
            color: #344054;
            font-family: 'Red Hat Display', sans-serif;
        }

        .form-control {
            font-family: 'Red Hat Display', sans-serif;
            padding: 10px 14px 10px 38px;
            border-radius: 6px;
            border: 1px solid #d0d5dd;
            font-size: .9rem;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-control:focus {
            border-color: #011835;
            box-shadow: 0 0 0 3px rgba(1,24,53,.1);
        }

        .input-icon-wrap { position: relative; }

        .input-icon-wrap > i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #98a2b3;
            font-size: 1rem;
            pointer-events: none;
            z-index: 5;
        }

        .btn-enviar {
            width: 100%;
            padding: 11px;
            background: #011835;
            color: #ffbb70;
            border: none;
            border-radius: 6px;
            font-size: .95rem;
            font-weight: 600;
            font-family: 'Red Hat Display', sans-serif;
            cursor: pointer;
            transition: opacity .2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-enviar:hover { opacity: .88; }

        @media (max-width: 767px) {
            body { flex-direction: column; }
            .login-brand { width: 100%; padding: 32px 24px 28px; }
            .login-form-wrap { width: 100%; padding: 32px 20px; }
        }
    </style>
</head>
<body>

    <!-- Painel esquerdo -->
    <div class="login-brand">
        <img src="{{ asset('assets/img/logo_VA.png') }}" alt="Logo Vanguarda Académica">
        <h1>Vanguarda Académica</h1>
        <p class="tagline">Revista Científica Multidisciplinar</p>
        <a href="{{ route('site.index') }}" class="btn-site">
            <i class="bi bi-globe2"></i> Visitar o website
        </a>
    </div>

    <!-- Painel direito -->
    <div class="login-form-wrap">
        <div class="login-box">

            <h2>Recuperar senha</h2>
            <p class="sub">
                Indique o e-mail associado à sua conta. Enviaremos um link
                para criar uma nova senha.
            </p>

            <x-auth-session-status class="mb-3" :status="session('status')" />

            @if ($errors->any())
                <div class="alert alert-danger d-flex align-items-start gap-2 py-2 mb-4">
                    <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                    <div>
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-4">
                    <label for="email" class="form-label">E-mail</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-envelope"></i>
                        <input type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               id="email" name="email"
                               value="{{ old('email') }}"
                               placeholder="seuemail@exemplo.com"
                               required autofocus autocomplete="email">
                    </div>
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-enviar">
                    <i class="bi bi-send"></i> Enviar link de recuperação
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('login') }}"
                   class="text-decoration-none small fw-semibold"
                   style="color:#011835;">
                    <i class="bi bi-arrow-left me-1"></i>Voltar ao login
                </a>
            </div>

        </div>
    </div>

</body>
</html>
