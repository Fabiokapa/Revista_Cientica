<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vanguarda Académica — Entrar</title>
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

        /* ── Painel esquerdo ── */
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
            letter-spacing: .3px;
            font-family: 'Red Hat Display', sans-serif;
        }

        .login-brand p.tagline {
            color: #7fa3c8;
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 0 0 32px;
        }

        .login-brand p.desc {
            color: #a8bfd4;
            font-size: .9rem;
            line-height: 1.7;
            max-width: 280px;
            margin: 0 0 40px;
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
            font-family: 'Red Hat Display', sans-serif;
            transition: background .2s, color .2s;
        }

        .btn-site:hover { background: #ffbb70; color: #011835; }

        /* ── Painel direito ── */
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

        /* campo com botão toggle: espaço extra à direita */
        .has-toggle {
            padding-right: 42px !important;
        }

        .form-control:focus {
            border-color: #011835;
            box-shadow: 0 0 0 3px rgba(1,24,53,.1);
            outline: none;
        }

        /* ── Campo com ícone ── */
        .input-icon-wrap {
            position: relative;
        }

        /* APENAS o ícone filho directo (não o ícone dentro do botão) */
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

        /* ── Botão mostrar/ocultar senha ── */
        .toggle-pw {
            position: absolute;
            right: 1px;
            top: 1px;
            bottom: 1px;
            width: 40px;
            background: transparent;
            border: none;
            border-radius: 0 6px 6px 0;
            color: #98a2b3;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            z-index: 5;
            transition: color .15s, background .15s;
        }

        .toggle-pw:hover {
            color: #011835;
            background: #f3f4f6;
        }

        /* ── Botão entrar ── */
        .btn-entrar {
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

        .btn-entrar:hover { opacity: .88; }

        .divider {
            border: none;
            border-top: 1px solid #e9ecef;
            margin: 28px 0;
        }

        /* ── Mobile ── */
        @media (max-width: 767px) {
            body { flex-direction: column; }
            .login-brand { width: 100%; padding: 32px 24px 28px; }
            .login-brand p.desc { display: none; }
            .login-form-wrap { width: 100%; padding: 32px 20px; }
        }
    </style>
</head>
<body>

    <!-- Painel esquerdo: identidade -->
    <div class="login-brand">
        <img src="{{ asset('assets/img/logo_VA.png') }}" alt="Logo Vanguarda Académica">
        <h1>Vanguarda Académica</h1>
        <p class="tagline">Revista Científica Multidisciplinar</p>
        <p class="desc">
            Plataforma de gestão editorial para submissão, revisão e publicação
            de artigos científicos de qualidade.
        </p>
        <a href="{{ route('site.index') }}" class="btn-site">
            <i class="bi bi-globe2"></i> Visitar o website
        </a>
    </div>

    <!-- Painel direito: formulário -->
    <div class="login-form-wrap">
        <div class="login-box">

            <h2>Bem-vindo</h2>
            <p class="sub">Inicie sessão na plataforma editorial</p>

            <x-auth-session-status class="mb-3" :status="session('status')" />

            @if ($errors->any())
                <div class="alert alert-danger d-flex align-items-start gap-2 py-2 mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                    <div>
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- E-mail -->
                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-envelope"></i>
                        <input type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               id="email" name="email"
                               value="{{ old('email') }}"
                               placeholder="seuemail@exemplo.com"
                               required autofocus autocomplete="username">
                    </div>
                </div>

                <!-- Senha -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <label for="password" class="form-label mb-0">Senha</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-decoration-none small fw-semibold"
                               style="color:#011835;">
                                Esqueceu a senha?
                            </a>
                        @endif
                    </div>
                    <div class="input-icon-wrap mt-1">
                        <i class="bi bi-lock"></i>
                        <input type="password"
                               class="form-control has-toggle @error('password') is-invalid @enderror"
                               id="password" name="password"
                               placeholder="••••••••"
                               required autocomplete="current-password">
                        <button type="button" class="toggle-pw" id="toggleBtn" tabindex="-1"
                                aria-label="Mostrar senha">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label small" for="remember">Manter sessão iniciada</label>
                </div>

                <button type="submit" class="btn-entrar">
                    <i class="bi bi-box-arrow-in-right"></i> Entrar
                </button>
            </form>

            <hr class="divider">

            <p class="text-center small text-muted mb-0">
                É autor?
                <a href="{{ route('site.entrar') }}"
                   class="text-decoration-none fw-semibold"
                   style="color:#011835;">
                    Aceda ao portal de autores
                </a>
            </p>

        </div>
    </div>

<script>
    document.getElementById('toggleBtn').addEventListener('click', function () {
        var input = document.getElementById('password');
        var icon  = document.getElementById('toggleIcon');
        var isHidden = input.type === 'password';

        input.type          = isHidden ? 'text' : 'password';
        icon.className      = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
        this.setAttribute('aria-label', isHidden ? 'Ocultar senha' : 'Mostrar senha');
    });
</script>

</body>
</html>
