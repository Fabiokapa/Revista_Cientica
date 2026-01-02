@extends('layouts.app_site')

@section('equipa_editoral')
<main class="main">
    <section class="section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <h2 class="mb-4" style="color: #ffbb70;">Equipa editorial</h2>

            <!-- Editor-Chefe -->
            <div class="row mb-5">
                @foreach ($editor_chefe as $chefe)
                    <div class="col-md-3 text-center editor-chefe">
                         <h4 style="color: #011835;">Editor-Chefe</h4>
                        <img src="{{ $chefe->foto_url }}?v={{ $chefe->updated_at->timestamp }}"
                             class="rounded-circle mb-2"
                             width="120"
                             alt="">

                        <h5 style="color: #011835;">Lic. {{ $chefe->name }}</h5>
                    </div>
                @endforeach
            </div>

            <!-- Editores Associados -->
          

            <!-- Conselho Editorial -->
            <div class="row mb-5">
                <div class="col-12">
                    <h4 style="color: #ffbb70;">Conselho Editorial</h4>
                    <div class="row">
                        @foreach ($usuarios as $usuario)
                            <div class="col-md-4 text-center mb-4">
                                <img src="{{ $usuario->foto_url }}?v={{ $usuario->updated_at->timestamp }}"
                                     class="rounded-circle mb-2"
                                     width="100"
                                     alt="">

                                <h5 style="color: #011835;">{{ $usuario->name }}</h5>
                                <p class="text-muted">{{ $usuario->especialidade }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Equipa Técnica -->
            <div class="row mb-5">
                <div class="col-12">
                    <h4 style="color: #ffbb70;">Equipa Técnica</h4>
                    <div class="row">
                        @foreach ($tecnica as $tecnico)
                            <div class="col-md-3 text-center mb-4">
                                <img src="{{ $tecnico->foto_url }}?v={{ $tecnico->updated_at->timestamp }}"
                                     class="rounded-circle mb-2"
                                     width="100"
                                     alt="Membro Técnico">

                                <h5 style="color: #011835;">{{ $tecnico->name }}</h5>
                                <p class="text-muted">{{ $tecnico->especialidade }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Revisores Ad Hoc -->
            <div class="row mb-5">
                <div class="col-12">
                    <h4 style="color: #ffbb70;">Revisores Ad Hoc</h4>
                    <p>Lista rotativa de revisores especialistas convidados para cada edição.</p>
                </div>
            </div>

        </div>
    </section>
</main>
@endsection
