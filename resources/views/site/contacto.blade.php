@extends('layouts.app_site')

@section('contacto')
  <main class="main">
    <section class="section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
          
          @include('components.alert')

            <h2 class="mb-4" style="color: #ffbb70;">Contato</h2>
        
            <div class="row">
                <div class="col-md-6">
                    <form action="{{route('contacto.store')}}" method="post">
                        @csrf

                        <!-- nome -->
                        <div class="mb-3">
                          <label for="nome" class="form-label">Nome</label>
                          <input type="text" class="form-control" id="nome" name="nome" required>
                        </div>

                        <!-- email -->
                        <div class="mb-3">
                          <label for="email" class="form-label">E-mail</label>
                          <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        
                        <!-- mensagem -->
                        <div class="mb-3">
                          <label for="mensagem" class="form-label">Mensagem</label>
                          <textarea class="form-control" id="mensagem" name="mensagem" rows="5" required></textarea>
                        </div>

                        <!-- botão enviar -->
                        <button type="submit" class="btn text-white" style="background-color: #011835; width: 150px;">Enviar</button>

                    </form>
                </div>
                
                <div class="col-md-6 mt-4">
                    <h5 style="color: #011835;">Informações Institucionais</h5>
                    <p><strong>E-mail:</strong> contato@vanguardaacademica.ao</p>
                    <p><strong>Telefone:</strong> (+244)  965 405 508 | 975 812 268</p>

                    <div class="mt-3">

                        <h5 style="color: #011835;">Redes Sociais</h5>

                        <div class="social-links d-flex gap-3 mt-3">
                            <a href="https://www.facebook.com/profile.php?id=61584093428645" target="_blank" class="facebook"><i class="bi bi-facebook"></i></a>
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