@extends('layouts.app_site')

@section('normas_autores')

    <main class="main">
        <section class="section">
            <div class="container">
                <h2 class="mb-4" style="color: #ffbb70;">Normas para autores</h2>
  
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-4">
                        <li class="breadcrumb-item"><a href="{{route('site.index')}}">Início</a></li>
                        <li class="breadcrumb-item active" aria-current="page" style="color: #011835;">Normas para autores</li>
                    </ol>
                </nav>
  
  
                <h4 style="color: #011835;">1. Escopo e Tipos de Manuscritos</h4>
                <p>A revista aceita artigos originais, revisões, relatos de caso e comunicações breves nas áreas de Ciências Exactas, Humanas, Biológicas e Sociais.</p>
  
                <div class="conteiner-normas-submissao">
                    <div>
                        <h4 style="color: #011835;">2. Estrutura do Artigo</h4>
                        <ul>
                            <li>Título (português e inglês)</li>
                            <li>Autores e área de actuação</li>
                            <li>Resumo (máx. 250 palavras) e palavras-chave</li>
                            <li>Abstract e keywords</li>
                            <li>Introdução, Métodos, Resultados, Discussão, considerações finais</li>
                            <li>Agradecimentos (opcional)</li>
                            <li>Referências (APA)</li>
                        </ul>
                    </div>
  
                    <div>
                        <h4 style="color: #011835;">3. Formatação</h4>
                        <ul>
                            <li>Fonte Calisto MT, tamanho 12, espaçamento 1,5</li>
                            <li>Máximo de 25 páginas</li>
                            <li>Tabelas e figuras devem ser numeradas e legendadas</li>
                          </ul>
                    </div>
  
                    <div>
                        <h4 style="color: #011835;">4. Política de Ética</h4>
                        <p>Os autores devem declarar inexistência de conflito de interesses e seguir as diretrizes éticas para pesquisa com seres humanos e animais.</p>  
                    </div>
  
                    <div>
                        <h4 style="color: #011835;">5. Submissão</h4>
                        <p>Os manuscritos devem ser enviados em formato DOCX ou PDF, acompanhados de carta de apresentação e declaração de
                          originalidade.</p>  
                    </div>
  
                    <div>
                        <h4 style="color: #011835;">6. Exemplo de Referência</h4>
                        <pre>Silva, J. P. (2020). Fundamentos da educação moderna. Editora Atlas.</pre>
                    </div>
                </div>
  
            </div>
        </section>
    </main>

    @include('components.footer')
@endsection