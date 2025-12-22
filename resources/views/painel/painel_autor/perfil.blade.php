@extends('layouts.app_autor')
@section('perfil_autor')

<div class="container-fluid py-4">
    <div class="row">
        <!-- Sidebar de Navegação -->
        <div class="col-lg-3 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center p-4">
                    <div class="position-relative d-inline-block mb-3">
                        <img src="{{ $autor->foto_perfil ? asset('storage/'.$autor->foto_perfil) : asset('assets/img/team/default.png') }}" 
                             alt="Foto de {{ $autor->nome }}" 
                             class="rounded-circle shadow" 
                             width="120" 
                             height="120"
                             style="object-fit: cover;">
                        <div class="position-absolute bottom-0 end-0 bg-success rounded-circle border border-3 border-white"
                             style="width: 20px; height: 20px;"></div>
                    </div>
                    <h5 class="mb-1" style="color: #011835;">{{ $autor->nome }}</h5>
                    <p class="text-muted mb-3">{{ $autor->area }}</p>
                    
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editarAutorModal">
                            <i class="bi bi-pencil-square me-2"></i>Editar Perfil
                        </button>
                    </div>
                </div>
            </div>

            <!-- Estatísticas Rápidas -->
            <div class="card shadow-sm border-0 mt-4">
                <div class="card-header bg-transparent border-0 pb-0">
                    <h6 class="mb-0" style="color: #011835;">Estatísticas</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="border-end">
                                <h5 class="mb-1" style="color: #011835;">12</h5>
                                <small class="text-muted">Artigos</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border-end">
                                <h5 class="mb-1" style="color: #28a745;">8</h5>
                                <small class="text-muted">Publicados</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <h5 class="mb-1" style="color: #ffc107;">4</h5>
                            <small class="text-muted">Em Revisão</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Conteúdo Principal -->
        <div class="col-lg-9">
            <!-- Cabeçalho -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h3 mb-1" style="color: #011835;">Perfil do Autor</h2>
                    <p class="text-muted mb-0">Gerencie suas informações pessoais e acompanhe suas publicações</p>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-download me-2"></i>Exportar
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-file-pdf me-2"></i>PDF</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-file-text me-2"></i>CSV</a></li>
                    </ul>
                </div>
            </div>

            <!-- Informações Pessoais -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-transparent border-0" style="background-color: #f8f9fa!important;">
                    <h5 class="mb-0" style="color: #011835;">
                        <i class="bi bi-person-badge me-2" style="color: #ffbb70;"></i>
                        Informações Pessoais
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small mb-1">Nome Completo</label>
                            <p class="mb-0" style="color: #011835;">{{ $autor->nome }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small mb-1">Email</label>
                            <p class="mb-0" style="color: #011835;">{{ $autor->email }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small mb-1">Telefone</label>
                            <p class="mb-0" style="color: #011835;">{{ $autor->telefone ?? 'Não informado' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small mb-1">ORCID</label>
                            <p class="mb-0" style="color: #011835;">
                                @if($autor->orcid)
                                    <a href="https://orcid.org/{{ $autor->orcid }}" target="_blank" class="text-decoration-none">
                                        {{ $autor->orcid }}
                                    </a>
                                @else
                                    Não informado
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informações Profissionais -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-transparent border-0" style="background-color: #f8f9fa!important;">
                    <h5 class="mb-0" style="color: #011835;">
                        <i class="bi bi-building me-2" style="color: #ffbb70;"></i>
                        Informações Profissionais
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small mb-1">Instituição</label>
                            <p class="mb-0" style="color: #011835;">{{ $autor->instituicao }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small mb-1">Área de Atuação</label>
                            <p class="mb-0" style="color: #011835;">{{ $autor->area }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small mb-1">País</label>
                            <p class="mb-0" style="color: #011835;">{{ $autor->pais }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small mb-1">Cidade</label>
                            <p class="mb-0" style="color: #011835;">{{ $autor->cidade }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mini Currículo -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-transparent border-0" style="background-color: #f8f9fa!important;">
                    <h5 class="mb-0" style="color: #011835;">
                        <i class="bi bi-file-text me-2" style="color: #ffbb70;"></i>
                        Mini Currículo
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-0" style="color: #495057; line-height: 1.6;">{{ $autor->curriculo }}</p>
                </div>
            </div>

            <!-- Artigos Publicados -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center" style="background-color: #f8f9fa!important;">
                    <h5 class="mb-0" style="color: #011835;">
                        <i class="bi bi-journal-text me-2" style="color: #ffbb70;"></i>
                        Artigos Publicados
                    </h5>
                    <span class="badge bg-primary">12 artigos</span>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <!-- Exemplo de artigo -->
                        <div class="list-group-item border-0 px-0 py-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1" style="color: #011835;">
                                        <a href="#" class="text-decoration-none">Título do Artigo Científico Inovador na Área de Pesquisa</a>
                                    </h6>
                                    <p class="mb-1 text-muted small">Revista de Ciências Avançadas • 2024</p>
                                    <div class="d-flex gap-2 mt-2">
                                        <span class="badge bg-success">Publicado</span>
                                        <span class="badge bg-secondary">DOI: 10.1234/abc.2024</span>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary border-0" type="button" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#"><i class="bi bi-eye me-2"></i>Visualizar</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="bi bi-download me-2"></i>Download</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-trash me-2"></i>Remover</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="list-group-item border-0 px-0 py-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1" style="color: #011835;">
                                        <a href="#" class="text-decoration-none">Estudo Comparativo de Métodos de Pesquisa em Ciência de Dados</a>
                                    </h6>
                                    <p class="mb-1 text-muted small">Journal of Data Science • 2023</p>
                                    <div class="d-flex gap-2 mt-2">
                                        <span class="badge bg-warning text-dark">Em Revisão</span>
                                        <span class="badge bg-secondary">Submetido: 15/03/2024</span>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary border-0" type="button" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#"><i class="bi bi-eye me-2"></i>Visualizar</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="bi bi-pencil me-2"></i>Editar</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Paginação -->
                    <nav aria-label="Navegação de artigos" class="mt-4">
                        <ul class="pagination justify-content-center mb-0">
                            <li class="page-item disabled">
                                <a class="page-link" href="#" tabindex="-1">Anterior</a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item">
                                <a class="page-link" href="#">Próxima</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Edição -->
<div class="modal fade" id="editarAutorModal" tabindex="-1" aria-labelledby="editarAutorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #011835; color: #fff;">
                <h5 class="modal-title" id="editarAutorModalLabel">
                    <i class="bi bi-pencil-square me-2"></i>Editar Perfil
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>

            <form action="{{ route('autor.update', $autor->id) }}" method="post" enctype="multipart/form-data" id="formEditarAutor">
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <!-- Upload de Foto -->
                    <div class="text-center mb-4">
                        <div class="position-relative d-inline-block">
                            <img id="previewFoto" 
                                 src="{{ $autor->foto_perfil ? asset('storage/'.$autor->foto_perfil) : asset('assets/img/team/default.png') }}" 
                                 class="rounded-circle shadow" 
                                 width="120" 
                                 height="120"
                                 style="object-fit: cover;"
                                 alt="Preview da foto">
                            <label for="fotoInput" class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle border border-3 border-white"
                                   style="width: 36px; height: 36px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-camera"></i>
                            </label>
                        </div>
                        <input type="file" id="fotoInput" class="form-control d-none" name="foto_perfil" accept="image/*">
                        <div class="mt-2">
                            <small class="text-muted">Clique na câmera para alterar a foto</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nome Completo <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control" name="nome" value="{{ $autor->nome }}" required>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control" name="email" value="{{ $autor->email }}" required>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nova Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control" name="password" placeholder="Deixe em branco para manter a atual">
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Telefone</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                <input type="text" class="form-control" name="telefone" value="{{ $autor->telefone }}">
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Instituição <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-building"></i></span>
                                <input type="text" class="form-control" name="instituicao" value="{{ $autor->instituicao }}" required>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Área de Atuação <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-briefcase"></i></span>
                                <input type="text" class="form-control" name="area" value="{{ $autor->area }}" required>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">País <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-globe"></i></span>
                                <select class="form-select" name="pais" required>
                                    <option value="Brasil" {{ $autor->pais == 'Brasil' ? 'selected' : '' }}>Brasil</option>
                                    <option value="Portugal" {{ $autor->pais == 'Portugal' ? 'selected' : '' }}>Portugal</option>
                                    <!-- Adicione mais países conforme necessário -->
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Cidade <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" class="form-control" name="cidade" value="{{ $autor->cidade }}" required>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">ORCID</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                                <input type="text" class="form-control" name="orcid" value="{{ $autor->orcid }}" placeholder="0000-0000-0000-0000">
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Declaração de Conflito</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-exclamation-triangle"></i></span>
                                <select name="conflito" class="form-select" required>
                                    <option value="nenhum" {{ $autor->conflito == 'nenhum' ? 'selected' : '' }}>Nenhum conflito declarado</option>
                                    <option value="sim" {{ $autor->conflito == 'sim' ? 'selected' : '' }}>Possui conflito de interesse</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Mini Currículo <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="curriculo" rows="4" required placeholder="Descreva brevemente sua formação e experiência profissional">{{ $autor->curriculo }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i>Cancelar
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-2"></i>Salvar Alterações
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .card {
        border: none;
        border-radius: 12px;
    }
    
    .card-header {
        border-radius: 12px 12px 0 0 !important;
        padding: 1.25rem 1.5rem;
    }
    
    .list-group-item:hover {
        background-color: #f8f9fa;
    }
    
    .badge {
        font-size: 0.75em;
    }
    
    .form-label {
        font-weight: 500;
    }
    
    .input-group-text {
        background-color: #f8f9fa;
        border-right: none;
    }
    
    .form-control, .form-select {
        border-left: none;
        padding-left: 0;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #011835;
        box-shadow: 0 0 0 0.2rem rgba(1, 24, 53, 0.25);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Preview da foto
        const fotoInput = document.getElementById('fotoInput');
        const previewFoto = document.getElementById('previewFoto');
        
        fotoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewFoto.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });

        // Validação do formulário
        const form = document.getElementById('formEditarAutor');
        form.addEventListener('submit', function(e) {
            let valid = true;
            
            // Validações podem ser adicionadas aqui
            
            if (!valid) {
                e.preventDefault();
            }
        });
    });
</script>
@endsection