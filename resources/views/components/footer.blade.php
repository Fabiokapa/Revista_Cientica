<footer id="footer" class="bg-dark text-light pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row">
    
          <!-- Sobre a revista -->
          <div class="col-md-4 mb-4 text-center text-md-start">
              <h5 class="fw-bold" style="color: #ffbb70;">VANGUARDA ACADÉMICA</h5>
              <p class="small">Revista Científica Multidisciplinar que promove a divulgação do conhecimento académico e científico.</p>
          </div>
    
          <!-- Links úteis -->
          <div class="col-md-4 mb-4 text-center">
              <h6 class="fw-semibold mb-3" style="color: #ffbb70;">Links Úteis</h6>
              <ul class="list-unstyled">
                  <li><a href="{{route("site.indexacacao_metricas")}}" class="text-decoration-none text-light small">Indexação e Metrica</a></li>
                  <li><a href="{{ route('site.politica_acesso_aberto_direito') }}" class="text-decoration-none text-light small">Política Editorial</a></li>
                  <li><a href="{{route('site.edicoes')}}" class="text-decoration-none text-light small">Edições Publicadas</a></li>
              </ul>
          </div>
    
          <!-- Contactos e redes sociais -->
          <div class="col-md-4 text-center text-md-end">
              <h6 class="fw-semibold mb-3" style="color: #ffbb70;">Contactos</h6>
              <p class="small mb-1">Email: <a href="contacto@vanguardaacademica.ao" class="text-light">contacto@vanguardaacademica.ao</a></p>
              <p class="small mb-2">Telefone: +244 965 405 508 | +244 975 812 268</p>
              <div>
                  <a href="https://www.facebook.com/profile.php?id=61584093428645" target="_blank"class="text-light me-2"><i class="bi bi-facebook fs-5"></i></a>
                  <a href="#" class="text-light me-2"><i class="bi bi-instagram fs-5"></i></a>
                  <a href="#" class="text-light"><i class="bi bi-linkedin fs-5"></i></a>
              </div>
          </div>
    
        </div>
  
    
        <div class="text-left small">
          © <span id="ano-atual"></span> VANGUARDA ACADÉMICA. Todos os direitos reservados.
        </div>
    </div>
</footer>

<script>
  document.getElementById("ano-atual").textContent = new Date().getFullYear();
</script>