<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vanguarda Académica — Criar conta de autor</title>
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

        /* ── Painel esquerdo (fixo) ── */
        .login-brand {
            width: 40%;
            min-height: 100vh;
            background: #011835;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 48px 40px;
            text-align: center;
            position: sticky;
            top: 0;
            align-self: flex-start;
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

        .login-brand .steps {
            width: 100%;
            max-width: 260px;
            text-align: left;
            margin: 0 0 40px;
        }

        .login-brand .steps li {
            color: #a8bfd4;
            font-size: .85rem;
            line-height: 1.6;
            list-style: none;
            padding: 6px 0;
            border-bottom: 1px solid rgba(255,255,255,.08);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .login-brand .steps li i {
            color: #ffbb70;
            font-size: .9rem;
            flex-shrink: 0;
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

        /* ── Painel direito (rolável) ── */
        .login-form-wrap {
            width: 60%;
            display: flex;
            justify-content: center;
            padding: 48px 32px;
        }

        .login-box {
            width: 100%;
            max-width: 520px;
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

        .section-label {
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #011835;
            border-bottom: 2px solid #011835;
            padding-bottom: 4px;
            margin: 24px 0 16px;
        }

        .form-label {
            font-size: .875rem;
            font-weight: 600;
            color: #344054;
            font-family: 'Red Hat Display', sans-serif;
        }

        .form-label .opt {
            font-weight: 400;
            color: #98a2b3;
            font-size: .8rem;
        }

        .form-control,
        .form-select {
            font-family: 'Red Hat Display', sans-serif;
            border-radius: 6px;
            border: 1px solid #d0d5dd;
            font-size: .9rem;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-control { padding: 10px 14px 10px 38px; }
        .form-select  { padding: 10px 14px; }

        .form-control.no-icon { padding-left: 14px; }

        .has-toggle { padding-right: 42px !important; }

        .form-control:focus,
        .form-select:focus {
            border-color: #011835;
            box-shadow: 0 0 0 3px rgba(1,24,53,.1);
            outline: none;
        }

        /* ── Campo com ícone ── */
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

        .toggle-pw:hover { color: #011835; background: #f3f4f6; }

        /* ── Botão registar ── */
        .btn-registar {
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
            margin-top: 8px;
        }

        .btn-registar:hover { opacity: .88; }

        .divider {
            border: none;
            border-top: 1px solid #e9ecef;
            margin: 28px 0;
        }

        /* ── Mobile ── */
        @media (max-width: 767px) {
            body { flex-direction: column; }
            .login-brand {
                width: 100%;
                min-height: auto;
                padding: 32px 24px 28px;
                position: static;
            }
            .login-brand p.desc,
            .login-brand .steps { display: none; }
            .login-form-wrap { width: 100%; padding: 32px 20px; }
        }
    </style>
</head>
<body>

    <!-- Painel esquerdo: identidade -->
    <div class="login-brand">
        <img src="{{ asset('assets/img/logo_VA.png') }}" alt="Logo Vanguarda Académica">
        <h1>Vanguarda Académica</h1>
        <p class="tagline">Portal do Autor</p>
        <ul class="steps">
            <li><i class="bi bi-1-circle-fill"></i> Crie a sua conta de autor</li>
            <li><i class="bi bi-2-circle-fill"></i> Aguarde a activação pelo editor</li>
            <li><i class="bi bi-3-circle-fill"></i> Submeta os seus artigos</li>
            <li><i class="bi bi-4-circle-fill"></i> Acompanhe o processo de revisão</li>
        </ul>
        <a href="{{ route('site.index') }}" class="btn-site">
            <i class="bi bi-globe2"></i> Visitar o website
        </a>
    </div>

    <!-- Painel direito: formulário -->
    <div class="login-form-wrap">
        <div class="login-box">

            <h2>Criar conta de autor</h2>
            <p class="sub">Preencha os dados abaixo para se registar na plataforma</p>

            @if (session('success'))
                <div class="alert alert-success d-flex align-items-start gap-2 py-2 mb-4">
                    <i class="bi bi-check-circle-fill mt-1"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger d-flex align-items-start gap-2 py-2 mb-4">
                    <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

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

            <form action="{{ route('autor.store') }}" method="POST">
                @csrf

                <!-- Dados pessoais -->
                <p class="section-label"><i class="bi bi-person me-1"></i>Dados pessoais</p>

                <div class="mb-3">
                    <label for="nome" class="form-label">Nome completo</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-person"></i>
                        <input type="text"
                               class="form-control @error('nome') is-invalid @enderror"
                               id="nome" name="nome" required
                               value="{{ old('nome') }}"
                               placeholder="Nome e apelido">
                    </div>
                    @error('nome') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="email" class="form-label">E-mail</label>
                        <div class="input-icon-wrap">
                            <i class="bi bi-envelope"></i>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" required
                                   value="{{ old('email') }}"
                                   placeholder="seuemail@exemplo.com">
                        </div>
                        @error('email') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="telefone" class="form-label">Telefone</label>
                        <div class="input-icon-wrap">
                            <i class="bi bi-telephone"></i>
                            <input type="number"
                                   class="form-control @error('telefone') is-invalid @enderror"
                                   id="telefone" name="telefone" required
                                   value="{{ old('telefone') }}"
                                   placeholder="900 000 000">
                        </div>
                        @error('telefone') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Senha</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-lock"></i>
                        <input type="password"
                               class="form-control has-toggle @error('password') is-invalid @enderror"
                               id="password" name="password" required
                               placeholder="Mínimo 6 caracteres"
                               autocomplete="new-password">
                        <button type="button" class="toggle-pw" id="toggleBtn" tabindex="-1"
                                aria-label="Mostrar senha">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                    @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <!-- Dados institucionais -->
                <p class="section-label"><i class="bi bi-building me-1"></i>Dados institucionais</p>

                <div class="mb-3">
                    <label for="instituicao" class="form-label">Instituição</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-building"></i>
                        <input type="text"
                               class="form-control @error('instituicao') is-invalid @enderror"
                               id="instituicao" name="instituicao" required
                               value="{{ old('instituicao') }}"
                               placeholder="Universidade / Empresa">
                    </div>
                    @error('instituicao') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="pais" class="form-label">País</label>
                        <select class="form-select @error('pais') is-invalid @enderror" id="pais" name="pais" required>
                            <option value="">— Selecione —</option>
                            @foreach(['Angola','Brasil','Portugal','Moçambique','Outro'] as $p)
                                <option value="{{ $p }}" {{ old('pais') == $p ? 'selected' : '' }}>{{ $p }}</option>
                            @endforeach
                        </select>
                        @error('pais') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="cidade" class="form-label">Cidade</label>
                        <div class="input-icon-wrap">
                            <i class="bi bi-geo-alt"></i>
                            <input type="text"
                                   class="form-control @error('cidade') is-invalid @enderror"
                                   id="cidade" name="cidade" required
                                   value="{{ old('cidade') }}"
                                   placeholder="Ex: Luanda">
                        </div>
                        @error('cidade') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="area" class="form-label">Área de actuação</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-journal-bookmark"></i>
                        <input type="text"
                               class="form-control @error('area') is-invalid @enderror"
                               id="area" name="area" required
                               value="{{ old('area') }}"
                               placeholder="Ex: Engenharia Informática">
                    </div>
                    @error('area') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <!-- Perfil académico -->
                <p class="section-label"><i class="bi bi-award me-1"></i>Perfil académico <span style="font-size:.7rem;font-weight:400;text-transform:none;letter-spacing:0;color:#98a2b3;">(opcional)</span></p>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="orcid" class="form-label">ORCID ID <span class="opt">(opcional)</span></label>
                        <div class="input-icon-wrap">
                            <i class="bi bi-fingerprint"></i>
                            <input type="text"
                                   class="form-control @error('orcid') is-invalid @enderror"
                                   id="orcid" name="orcid"
                                   value="{{ old('orcid') }}"
                                   placeholder="0000-0000-0000-0000">
                        </div>
                        @error('orcid') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="curriculo" class="form-label">Link do currículo <span class="opt">(opcional)</span></label>
                        <div class="input-icon-wrap">
                            <i class="bi bi-link-45deg"></i>
                            <input type="url"
                                   class="form-control @error('curriculo') is-invalid @enderror"
                                   id="curriculo" name="curriculo"
                                   value="{{ old('curriculo') }}"
                                   placeholder="https://lattes.cnpq.br/...">
                        </div>
                        @error('curriculo') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- Declarações -->
                <p class="section-label"><i class="bi bi-shield-check me-1"></i>Declarações</p>

                <div class="mb-3">
                    <label for="conflito" class="form-label">Conflito de interesses</label>
                    <select class="form-select @error('conflito') is-invalid @enderror" id="conflito" name="conflito" required>
                        <option value="">— Selecione —</option>
                        <option value="nenhum" {{ old('conflito') == 'nenhum' ? 'selected' : '' }}>Declaro que não há conflito</option>
                        <option value="sim"    {{ old('conflito') == 'sim'    ? 'selected' : '' }}>Sim, existe conflito</option>
                    </select>
                    @error('conflito') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4 form-check">
                    <input class="form-check-input" type="checkbox" id="termos" name="termos" required>
                    <label class="form-check-label small" for="termos">
                        Li e aceito a
                        <a href="{{ route('site.politica_acesso_aberto_direito') }}" target="_blank"
                           style="color:#011835;font-weight:600;">política editorial</a>
                        da Vanguarda Académica.
                    </label>
                </div>

                <button type="submit" class="btn-registar">
                    <i class="bi bi-person-plus"></i> Criar conta
                </button>
            </form>

            <hr class="divider">

            <p class="text-center small text-muted mb-0">
                Já tem conta?
                <a href="{{ route('site.entrar') }}"
                   class="text-decoration-none fw-semibold"
                   style="color:#011835;">
                    Entrar
                </a>
            </p>

        </div>
    </div>

<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script>
    document.getElementById('toggleBtn').addEventListener('click', function () {
        var input = document.getElementById('password');
        var icon  = document.getElementById('toggleIcon');
        var isHidden = input.type === 'password';

        input.type     = isHidden ? 'text' : 'password';
        icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
        this.setAttribute('aria-label', isHidden ? 'Ocultar senha' : 'Mostrar senha');
    });
</script>

</body>
</html>
