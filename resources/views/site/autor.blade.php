<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Registro de Autor - Vanguarda Académica</title>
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

    /* Coluna da imagem */
    .auth-image {
      flex: 1;
      background-image: url('/assets/img/aut_registro.png'); /* Troque para sua imagem */
      background-size: cover;
      background-position: center;
    }

    /* Coluna do formulário */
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

<main>
  <div class="auth-wrapper">
      <!-- Lado esquerdo: imagem -->
      <div class="auth-image">
          <div class="p-5">  
            <a href="{{route('site.index')}}"><i class="bi bi-arrow-left text-white"></i></a>
          </div>
      </div>

      <!-- Lado direito: formulário -->
      <div class="auth-form">
          <div class="auth-card">
              <h2 class="mb-4" style="color: #011835;">Registro do autor</h2>
          
            @include('components.alert')

              <!-- Erros do formulário -->
              @if ($errors->any())
                  <div class="alert alert-danger">
                      <ul>
                          @foreach ($errors->all() as $error)
                              <li>{{ $error }}</li>
                          @endforeach
                      </ul>
                  </div>
              @endif

              <form action="{{route('autor.store')}}" method="post">
                      
                  @csrf
                  <div class="mb-3">
                      <label for="nome" class="form-label">Nome completo *</label>
                      <input type="text" class="form-control" id="nome" name="nome" required value="{{old('nome')}}">
                      @error('nome') <span class="text-danger">{{$message}}</span> @enderror
                  </div>

                  <div class="mb-3">
                      <label for="email" class="form-label">Email *</label>
                      <input type="email" class="form-control" id="email" name="email" required value="{{old('email')}}">
                      @error('email') <span class="text-danger">{{$message}}</span> @enderror
                  </div>

                  <div class="mb-3">
                      <label for="password" class="form-label">Senha *</label>
                      <input type="password" class="form-control" id="password" name="password" required>
                  </div>

                  <div class="mb-3">
                      <label for="telefone" class="form-label">Telefone *</label>
                      <input type="number" class="form-control" id="telefone" name="telefone" required value="{{old('telefone')}}">
                      @error('telefone') <span class="text-danger">{{$message}}</span> @enderror
                  </div>

                  <div class="mb-3">
                      <label for="instituicao" class="form-label">Instituição *</label>
                      <input type="text" class="form-control" id="instituicao" name="instituicao" required value="{{old('instituicao')}}">
                      @error('instituicao') <span class="text-danger">{{$message}}</span> @enderror
                  </div>

                  <div class="mb-3">
                      <label for="pais" class="form-label">País *</label>
                      <select class="form-select" id="pais" name="pais" required>
                      <option value="">-- Selecione o país --</option>
                      <option value="Angola">Angola</option>
                      <option value="Brasil">Brasil</option>
                      <option value="Portugal">Portugal</option>
                      <option value="Moçambique">Moçambique</option>
                      <option value="Outro">Outro</option>
                      </select>
                      @error('pais') <span class="text-danger">{{$message}}</span> @enderror
                  </div>

                  <div class="mb-3">
                      <label for="cidade" class="form-label">Cidade *</label>
                      <input type="text" name="cidade" required class="form-control" value="{{old('cidade')}}">
                      @error('cidade') <span class="text-danger">{{$message}}</span> @enderror
                  </div>

                  <div class="mb-3">
                      <label for="orcid" class="form-label">ORCID ID (opcional)</label>
                      <input type="text" class="form-control" id="orcid" name="orcid" placeholder="https://orcid.org/0000-0000-0000-0000">
                      @error('orcid') <span class="text-danger">{{$message}}</span> @enderror
                  </div>

                  <div class="mb-3">
                      <label for="curriculo" class="form-label">Link do Currículo</label>
                      <input type="url" class="form-control" id="curriculo" name="curriculo">
                      @error('curriculo') <span class="text-danger">{{$message}}</span> @enderror
                  </div>

                  <div class="mb-3">
                      <label for="area" class="form-label">Área de atuação *</label>
                      <input type="text" class="form-control" id="area" name="area" required>
                      @error('area') <span class="text-danger">{{$message}}</span> @enderror
                  </div>

                  <div class="mb-3">
                      <label class="form-label">Conflito de interesses *</label>
                      <select class="form-select" name="conflito" required>
                      <option value="">-- Selecione --</option>
                      <option value="nenhum">Declaro que não há conflito</option>
                      <option value="sim">Sim, existe conflito</option>
                      </select>
                      @error('conflito') <span class="text-danger">{{$message}}</span> @enderror
                  </div>

                  <div class="mb-4 form-check">
                      <input class="form-check-input" type="checkbox" id="termos" name="termos" required>
                      <label class="form-check-label" for="termos">
                      Declaro que li e aceito a <a href="#">política editorial</a>.
                      </label>
                  </div>

                  <div class="d-grid">
                      <button type="submit" class="btn text-white" style="background-color: #011835">Cadastrar</button>
                  </div>
              </form>

              <div class="mt-3 text-center d-flex flex-column gap-3">
                  <a href="{{route('site.entrar')}}">Já tenho uma conta!</a>
              </div>
          </div>
      </div>
      
  </div>
</main>
</body>
</html>
