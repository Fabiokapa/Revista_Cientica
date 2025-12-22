@extends('layouts.app_admin')
@section('admin_edicoes')
    <main>
        <section class="section">
            <div class="container form-container">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-4" style="color: #011835;">Adicionar novo revisor</h2>
                    <a href="{{route('revisores.index')}}" class="btn" style="border-color:#011835; color:#011835;">Todos os revisores</a>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
            
                <form action="{{ route('revisores.store') }}" method="post" autocomplete="off">
                    @csrf
                    <div class="form-section">

                        <div class="mb-3">
                            <label for="volume" class="form-label">Nome</label>
                            <input type="text" class="form-control" id="nome" name="nome" required>
                            @error('nome')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            @error('email')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="especialidade" class="form-label">Especialidade</label>
                            <input type="text" class="form-control" id="nome" name="especialidade" required>
                            @error('especialidade')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-section">
                        <button type="submit" class="btn btn-primary w-100">Adicionar novo revisor</button>
                    </div>
                </form>
            </div>
        </section>
    </main>
@endsection