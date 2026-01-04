@extends('layouts.app_site')

@section('artigo')

  <main class="main">
    <section class="section">
        <div class="container">
            <h2 class="mb-4" style="color: #ffbb70;">Contato a Vanguarda Académica</h2>
        
            <div class="row">
                <div class="col-md-6">
                    <form action="#" method="post">
                        <div class="mb-3">
                          <label for="nome" class="form-label">Nome</label>
                          <input type="text" class="form-control" id="nome" name="nome" required>
                        </div>

                        <div class="mb-3">
                          <label for="email" class="form-label">E-mail</label>
                          <input type="email" class="form-control" id="email" name="email" required>
                        </div>

                        <div class="mb-3">
                          <label for="mensagem" class="form-label">Mensagem</label>
                          <textarea class="form-control" id="mensagem" name="mensagem" rows="5" required></textarea>
                        </div>

                        <button type="submit" class="btn text-white" style="background-color: #011835; width: 150px;">Enviar</button>
                    </form>
                </div>
                
                <div class="col-md-6 mt-4">
                    <h5 style="color: #011835;">Informações Institucionais</h5>
                    <p><strong>E-mail:</strong> contato@revistacientifica.com.br</p>
                    <p><strong>Telefone:</strong> (+244)  963-258-147</p>

                    <div class="mt-3">
                        <h5 style="color: #011835;">Redes Sociais</h5>
                        
                        <div class="social-links d-flex gap-3 mt-3">
                            <a href="#" class="twitter"><i class="bi bi-twitter"></i></a>
                            <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
  </main>

@endsection



                      <!-- informações para editores e revisores -->
                  @auth
                    @if((Auth::user()->tipo === 'editor_chefe' || Auth::user()->tipo === 'revisor'))
                      <div class="row mb-3">
                          <div class="col-md-6">
                              <strong>Revisor</strong>
                              <p>{{ $revisor_cientifico->name ?? 'Nenhum' }}</p>
                      </div>
                      @endif
                  @endauth

                  @auth
                      @if((Auth::user()->tipo === 'editor_chefe' || Auth::user()->tipo === 'editor'))
                              <div class="col-md-6">
                                  <strong>Editor</strong>
                                  <p>
                                      {{ $editor_cientifico->name ?? 'Nenhum' }}
                                  </p>
                              </div>
                          </div>
                      @endif
                  @endauth