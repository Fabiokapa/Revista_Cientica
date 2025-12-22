@extends('layouts.app_autor')

@section('dashboard')
    <main class="main p-5">
        <section class="section">

            <div class="container painel-container">
                <h2 class="mb-3" style="color: #011835">Painel do autor/a</h2>
                <div class="alert alert-info mb-4" role="alert">
                    Bem-vindo, <strong>{{ Auth::guard('autor')->user()->nome }}</strong>! Aqui você pode acompanhar suas submissões, enviar novos artigos e receber notificações da equipe editorial.
                </div>
            </div>

            <div class="container py-2">        
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="{{route('painel.painel_autor.minhas_submicoes')}}">
                            <div class="card p-3" style="background-color: #011835">
                                <h5 style="color:#ffbb70;">Submissões total</h5>
                                <div class="d-flex justify-content-between text-white">
                                    <p>total de subimissões</p>
                                    <h4 class="fw-bold text-end fs-2">{{$total_artigos ?? '0'}}</h4>
                                </div>
                            </div>
                        </a>
                    </div>
        
                    <div class="col-md-3">
                        <a href="{{route('painel.painel_autor.submissao_aprovadas')}}">
                            <div class="card p-3" style="background-color: #011835">
                                <h5 style="color:#ffbb70;">Aprovados</h5>
                                <div class="d-flex justify-content-between text-white">
                                    <p>total de subimissão aprovados</p>
                                    <h4  class="fw-bold text-end fs-2">{{$artigos_aprovado ?? '0'}}</h4>
                                </div>
                            </div>
                        </a>
                    </div>
                    
                    <div class="col-md-3">
                        <a href="{{route('painel.painel_autor.submissao_rejeitados')}}">
                            <div class="card p-3" style="background-color: #011835">
                                <h5 style="color:#ffbb70;">Rejeitados</h5>
                                <div class="d-flex justify-content-between text-white">
                                    <p>total de subimissão rejeitados</p>
                                    <h4  class="fw-bold text-end fs-2">{{$artigos_rejeitados ?? '0'}}</h4>
                                </div>
                            </div>
                        </a>
                    </div>
        
                    <div class="col-md-3">
                        <a href="{{route('painel.painel_autor.submissao_revisao')}}">
                            <div class="card p-3" style="background-color: #011835">
                                <h5 style="color:#ffbb70;">Revisão</h5>
                                <div class="d-flex justify-content-between text-white">
                                    <p>total subimissão para revisão</p>
                                    <h4  class="fw-bold text-end fs-2">{{$artigos_revisao ?? '0'}}</h4>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

        </section>
    </main>
@endsection