@extends('layouts.app_site')

@section('equipa_editoral')
<main class="main">
    <section class="section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <h2 class="mb-5" style="color: #ffbb70;">Equipa Editorial</h2>

            <!-- Editor-Chefe -->
            @if($editor_chefe->isNotEmpty())
                <div class="mb-5">
                    <h4 class="mb-4" style="color: #011835; padding-bottom: .5rem; display:inline-block;">Editor-Chefe</h4>
                    <div class="row">
                        @foreach ($editor_chefe as $chefe)
                            <div class="col-md-3 col-sm-6 text-center mb-4">
                                <img src="{{ $chefe->foto_url }}"
                                     class="rounded-circle mb-3 shadow-sm"
                                     alt="Foto de {{ $chefe->name }}"
                                     style="width:130px; height:130px; object-fit:cover; object-position:center top; border:3px solid #ffbb70;">
                                <h5 class="mb-0" style="color: #011835;">{{ $chefe->name }}</h5>
                                <small class="text-muted">{{ $chefe->universidade }}</small>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Conselho Editorial -->
            @if($usuarios->isNotEmpty())
                <div class="mb-5">
                    <h4 class="mb-4" style="color: #ffbb70; padding-bottom: .5rem; display:inline-block;">Comissão Científica Nacional</h4>
                    <div class="row">
                        @foreach ($usuarios as $usuario)
                            <div class="col-md-3 col-sm-6 text-center mb-4">
                                <img src="{{ $usuario->foto_url }}"
                                     class="rounded-circle mb-3 shadow-sm"
                                     alt="Foto de {{ $usuario->name }}"
                                     style="width:110px; height:110px; object-fit:cover; object-position:center top; border:3px solid #011835;">
                                <h5 class="mb-0" style="color: #011835; font-size: 1rem;">{{ $usuario->name }}</h5>
                                <small class="text-muted">{{ $usuario->universidade }}</small>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Comissão Científica Internacional -->
            @if($comissao_internacional->isNotEmpty())
                <div class="mb-5">
                    <h4 class="mb-4" style="color: #ffbb70; padding-bottom: .5rem; display:inline-block;">Comissão Científica Internacional</h4>
                    <div class="row">
                        @foreach ($comissao_internacional as $membro)
                            <div class="col-md-3 col-sm-6 text-center mb-4">
                                <img src="{{ $membro->foto_url }}"
                                     class="rounded-circle mb-3 shadow-sm"
                                     alt="Foto de {{ $membro->name }}"
                                     style="width:110px; height:110px; object-fit:cover; object-position:center top; border:3px solid #ffbb70;">
                                <h5 class="mb-0" style="color: #011835; font-size: 1rem;">{{ $membro->name }}</h5>
                                <small class="text-muted d-block">{{ $membro->universidade }}</small>
                                <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $membro->tipo)) }}</small>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Equipa Técnica -->
            @if($tecnica->isNotEmpty())
                <div class="mb-5">
                    <h4 class="mb-4" style="color: #ffbb70; padding-bottom: .5rem; display:inline-block;">Equipa Técnica</h4>
                    <div class="row">
                        @foreach ($tecnica as $tecnico)
                            <div class="col-md-3 col-sm-6 text-center mb-4">
                                <img src="{{ $tecnico->foto_url }}"
                                     class="rounded-circle mb-3 shadow-sm"
                                     alt="Foto de {{ $tecnico->name }}"
                                     style="width:110px; height:110px; object-fit:cover; object-position:center top; border:3px solid #011835;">
                                <h5 class="mb-0" style="color: #011835; font-size: 1rem;">{{ $tecnico->name }}</h5>
                                <small class="text-muted">{{ $tecnico->universidade }}</small>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Revisores Ad Hoc -->
            <div class="mb-5">
                <h4 class="mb-3" style="color: #ffbb70; padding-bottom: .5rem; display:inline-block;">Revisores Ad Hoc</h4>
                <p class="text-muted mt-3">Lista rotativa de revisores especialistas convidados para cada edição.</p>
            </div>

        </div>
    </section>
</main>
@endsection
