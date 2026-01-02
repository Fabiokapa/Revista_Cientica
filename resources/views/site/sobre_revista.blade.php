@extends('layouts.app_site')

@section('sobre_revista')
<main class="main">
    
    <!-- Sobre Section -->
    <section id="sobre-revista" class="about section">
        <div class="container">
            <h2 class="mb-4" style="color: #ffbb70;">Sobre a revista</h2>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-4">
                    <li class="breadcrumb-item"><a href="{{route('site.index')}}">Início</a></li>
                    <li class="breadcrumb-item active" aria-current="page" style="color: #011835;">Sobre a revista</li>
                </ol>
            </nav>

            <p><strong style="color: #011835;">Missão:</strong> Promover, divulgar e incentivar a produção científica e a reflexão crítica em diversas
            áreas do saber, contribuindo para o avanço do conhecimento académico, o
            desenvolvimento social e a inovação científica.</p>

            <p><strong style="color: #011835;">Vissão:</strong> Ser uma referência editorial em inovação científica, diálogo interdisciplinar e
            pensamento crítico, consolidando-se como um espaço de excelência e vanguarda na
            publicação de trabalhos académicos de impacto local e internacional.</p>

            <p><strong style="color: #011835;">Valores:</strong>
                Rigor científico Ética e integridade Excelência académica Independência intelectual Multidisciplinaridade
                Inclusão e diversidade Responsabilidade social Transparência Acesso ao conhecimento.
            </p>

            <p><strong style="color: #011835;">Escopo:</strong> A Revista Científica publica artigos originais, revisões, relatos de caso e comunicações breves nas áreas de Ciências Exactas, Humanas, Biológicas e Sociais.</p>

            <p><strong style="color: #011835;">Política Editorial:</strong> Todos os artigos são avaliados por pares em sistema duplo-cego. A revista adota política de acesso aberto e não cobra taxas de submissão ou publicação.</p>

            <p><strong style="color: #011835;">Periodicidade:</strong> {{$revista->periodicidade ?? 'N/A'}}</p>

            <p><strong style="color: #011835;">Contato:</strong> contacto@vanguardaacademica.ao</p>
        </div>
    </section> <!-- /Sobre Section -->

</main>

    <br/>
    <br/>
    <br/>
    <br/>
    <br/>
    <br/>
    <br/>

@endsection