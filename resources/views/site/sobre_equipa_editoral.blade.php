@extends('layouts.app_site')

@section('equipa_editoral')
    <main class="main">
        <section class="section">
            <div class="container conteiner-equipe">
                <h2 class="mb-4" style="color: #ffbb70;">Equipa editorial</h2>
                <div class="row mb-5">
                    @foreach ($editor_chefe as $chefe)
                        <div class="col-md-3 text-center" id="editor-chefe">
                            @if($chefe->foto && file_exists(public_path('storage/'.$chefe->foto)))
                                <img src="{{ asset('storage/'.$chefe->foto) }}" class="rounded-circle mb-2" width="120" alt="Editor-Chefe">
                            @else
                                <img src="{{ asset('/images/default-avatar.jpg') }}" class="rounded-circle mb-2" width="120" alt="Editor-Chefe">
                            @endif
                            <h5 style="color: #011835;">Dr. {{$chefe->name}}</h5>
                            <p class="text-muted">Especialidade<br>{{$chefe->especialidade}}</p>
                        </div>
                    @endforeach

                    <div class="col-md-9">
                        <h4 style="color: #011835;">Editores Associados</h4>
                        @foreach ($editores as $editor)
                            <div class="col-md-3 text-center mb-4">
                                @if($editor->foto && file_exists(public_path('storage/'.$editor->foto)))
                                    <img src="{{ asset('storage/'.$editor->foto) }}" class="rounded-circle mb-2" width="100" alt="Editor Associado">
                                @else
                                    <img src="{{ asset('images/default-avatar.png') }}" class="rounded-circle mb-2" width="100" alt="Editor Associado">
                                @endif
                                <h6>{{$editor->name}}</h6>
                                <p class="text-muted">{{$editor->especialidade}}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Lista do Conselho Editorial -->
                <div class="row mb-5">
                    <div class="col-12">
                        <h4 style="color: #ffbb70;">Conselho Editorial</h4>
                        <div class="row">
                            @foreach ($usuarios as $usuario)
                                <div class="col-md-4 text-center mb-4">
                                    @if($usuario->foto && file_exists(public_path('storage/'.$usuario->foto)))
                                        <img src="{{ asset('storage/'.$usuario->foto) }}" class="rounded-circle mb-2" width="100" alt="Conselheiro Editorial">
                                    @else
                                        <img src="{{ asset('images/default-avatar.png') }}" class="rounded-circle mb-2" width="100" alt="Conselheiro Editorial">
                                    @endif
                                    <h6>{{$usuario->name}}</h6>
                                    <p class="text-muted">{{$usuario->especialidade}}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Lista da Equipa Técnica -->
                <div class="row mb-5">
                    <div class="col-12">
                      <h4 style="color: #ffbb70;">Equipa Técnica</h4>
                      <div class="row">
                            @foreach ($tecnica as $tecnico)
                                <div class="col-md-3 text-center mb-4">
                                    @if($tecnico->foto && file_exists(public_path('storage/'.$tecnico->foto)))
                                        <img src="{{ asset('storage/'.$tecnico->foto) }}" class="rounded-circle mb-2" width="100" alt="Membro Técnico">
                                    @else
                                        <img src="{{ asset('images/default-avatar.jpg') }}" class="rounded-circle mb-2" width="100" alt="Membro Técnico">
                                    @endif
                                    <h6>{{$tecnico->name}}</h6>
                                    <p class="text-muted">{{$tecnico->especialidade}}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <!-- Lista de Revisores Ad Hoc -->
                <div class="row mb-5">
                    <div class="col-12">
                        <h4 style="color: #ffbb70;">Revisores Ad Hoc</h4>
                        <p>Lista rotativa de revisores especialistas convidados para cada edição.</p>
                        <ul class="row">
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    </main>
    @include('components.footer')
@endsection