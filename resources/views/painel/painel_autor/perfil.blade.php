@extends('layouts.app_admin')
@section('perfil_autor')

    @include('components.sidebar_app')

    <div class="main-content">
        @include('components.topbar')

        <main class="content-area">
            @include('components.alert')

            <div class="container py-3">

                <!-- Cabeçalho -->
                <div class="page-header-row">
                    <div>
                        <h2 class="page-title">O meu perfil</h2>
                        <p class="page-subtitle">Consulte e actualize as suas informações de autor</p>
                    </div>
                    <button class="btn-custom" data-bs-toggle="modal" data-bs-target="#modalEditarPerfil">
                        <i class="bi bi-pencil-square"></i> Editar perfil
                    </button>
                </div>

                <div class="row g-4">

                    <!-- Coluna esquerda: avatar + estatísticas -->
                    <div class="col-lg-3">

                        <!-- Avatar -->
                        <div class="card shadow-sm border-0 text-center p-4">
                            <div class="position-relative d-inline-block mx-auto mb-3">
                                <img src="{{ $autor->foto_url }}"
                                     alt="Foto de {{ $autor->nome }}"
                                     class="rounded-circle"
                                     width="110" height="110"
                                     style="object-fit:cover;border:3px solid #ffbb70;">
                                @if($autor->ativo)
                                    <span class="position-absolute bottom-0 end-0 bg-success rounded-circle border border-3 border-white"
                                          style="width:18px;height:18px;" title="Conta activa"></span>
                                @endif
                            </div>
                            <h5 class="mb-1" style="color:#011835;">{{ $autor->nome }}</h5>
                            <p class="text-muted small mb-3">{{ $autor->area }}</p>
                            @if($autor->orcid)
                                <a href="https://orcid.org/{{ $autor->orcid }}"
                                   target="_blank"
                                   class="badge text-decoration-none mb-1"
                                   style="background:#a6ce39;color:#fff;font-size:.78rem;">
                                    <i class="bi bi-person-badge me-1"></i>ORCID
                                </a>
                            @endif
                        </div>

                        <!-- Estatísticas -->
                        <div class="card shadow-sm border-0 mt-3">
                            <div class="card-body p-3">
                                <p class="text-muted small fw-semibold mb-3 text-uppercase" style="letter-spacing:.6px;">Estatísticas</p>
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span class="small text-muted">Total de artigos</span>
                                    <span class="fw-bold" style="color:#011835;">{{ $totalArtigos }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span class="small text-muted">Publicados</span>
                                    <span class="fw-bold text-success">{{ $totalPublicados }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center py-2">
                                    <span class="small text-muted">Em revisão</span>
                                    <span class="fw-bold text-warning">{{ $totalRevisao }}</span>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Coluna direita: dados e artigos -->
                    <div class="col-lg-9">

                        <!-- Dados pessoais -->
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header card-header-dark">
                                <h5 class="mb-0">
                                    <i class="bi bi-person-badge me-2"></i>Dados pessoais
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <p class="mb-1 text-muted small">Nome completo</p>
                                        <p class="mb-0 fw-semibold">{{ $autor->nome }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1 text-muted small">E-mail</p>
                                        <p class="mb-0 fw-semibold">{{ $autor->email }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1 text-muted small">Telefone</p>
                                        <p class="mb-0 fw-semibold">{{ $autor->telefone ?? '—' }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1 text-muted small">ORCID</p>
                                        <p class="mb-0 fw-semibold">
                                            @if($autor->orcid)
                                                <a href="https://orcid.org/{{ $autor->orcid }}"
                                                   target="_blank" class="text-decoration-none" style="color:#011835;">
                                                    {{ $autor->orcid }}
                                                </a>
                                            @else
                                                —
                                            @endif
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1 text-muted small">Conflito de interesses</p>
                                        <p class="mb-0">
                                            @if($autor->conflito)
                                                <span class="badge bg-danger">Declarado</span>
                                            @else
                                                <span class="badge bg-success">Nenhum</span>
                                            @endif
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1 text-muted small">Membro desde</p>
                                        <p class="mb-0 fw-semibold">{{ $autor->created_at->format('d/m/Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Dados institucionais -->
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header card-header-dark">
                                <h5 class="mb-0">
                                    <i class="bi bi-building me-2"></i>Dados institucionais
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <p class="mb-1 text-muted small">Instituição</p>
                                        <p class="mb-0 fw-semibold">{{ $autor->instituicao }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1 text-muted small">Área de actuação</p>
                                        <p class="mb-0 fw-semibold">{{ $autor->area }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1 text-muted small">País</p>
                                        <p class="mb-0 fw-semibold">{{ $autor->pais }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1 text-muted small">Cidade</p>
                                        <p class="mb-0 fw-semibold">{{ $autor->cidade }}</p>
                                    </div>
                                    @if($autor->curriculo)
                                        <div class="col-12">
                                            <p class="mb-1 text-muted small">Mini currículo</p>
                                            <p class="mb-0" style="line-height:1.7;">{{ $autor->curriculo }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Artigos publicados -->
                        <div class="card shadow-sm border-0">
                            <div class="card-header card-header-dark d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="bi bi-journal-text me-2"></i>Artigos publicados
                                </h5>
                                <span class="badge" style="background:#ffbb70;color:#011835;">{{ $totalPublicados }}</span>
                            </div>
                            <div class="card-body p-0">
                                @php
                                    $artigosPublicados = $autor->artigos()
                                        ->where('status', 'Publicado')
                                        ->with('edicao')
                                        ->latest()
                                        ->get();
                                @endphp
                                @if($artigosPublicados->isEmpty())
                                    <div class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                        Nenhum artigo publicado ainda.
                                    </div>
                                @else
                                    <div class="list-group list-group-flush">
                                        @foreach($artigosPublicados as $artigoP)
                                            <div class="list-group-item border-0 px-4 py-3">
                                                <div class="d-flex justify-content-between align-items-start gap-3">
                                                    <div class="flex-grow-1">
                                                        <p class="mb-1 fw-semibold" style="color:#011835;">
                                                            {{ $artigoP->titulo }}
                                                        </p>
                                                        <p class="mb-0 text-muted small">
                                                            @if($artigoP->edicao)
                                                                <i class="bi bi-book me-1"></i>{{ $artigoP->edicao->volume }} {{ $artigoP->edicao->volume_numero }}
                                                                &nbsp;·&nbsp;
                                                            @endif
                                                            @if($artigoP->data_publicacao)
                                                                {{ $artigoP->data_publicacao->format('d/m/Y') }}
                                                            @endif
                                                        </p>
                                                    </div>
                                                    <div class="d-flex gap-2 flex-shrink-0">
                                                        <a href="{{ route('site.artigo', $artigoP->id) }}"
                                                           target="_blank"
                                                           class="btn btn-sm btn-outline-secondary"
                                                           title="Ver no site">
                                                            <i class="bi bi-globe2"></i>
                                                        </a>
                                                        <a href="{{ route('painel.painel_autor.detalhes_submissao', $artigoP->id) }}"
                                                           class="btn btn-sm btn-outline-secondary"
                                                           title="Ver detalhes">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </main>
    </div>

<!-- Modal: Editar perfil -->
<div class="modal fade" id="modalEditarPerfil" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header card-header-dark">
                <h5 class="modal-title">
                    <i class="bi bi-pencil-square me-2"></i>Editar perfil
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('autor.update', $autor->id) }}" method="POST"
                  enctype="multipart/form-data" id="formEditarPerfil">
                @csrf
                @method('PUT')
                {{-- Mantém o estado de ativo sem expor ao autor --}}
                <input type="hidden" name="ativo" value="{{ $autor->ativo ? 1 : 0 }}">
                <input type="hidden" name="conflito" value="{{ $autor->conflito ? 'sim' : 'nenhum' }}">

                <div class="modal-body row g-3">

                    <!-- Foto de perfil -->
                    <div class="col-12 text-center mb-2">
                        <div class="position-relative d-inline-block">
                            <img id="previewFoto"
                                 src="{{ $autor->foto_url }}"
                                 class="rounded-circle"
                                 width="100" height="100"
                                 style="object-fit:cover;border:3px solid #ffbb70;"
                                 alt="Foto de {{ $autor->nome }}">
                            <label for="fotoInput"
                                   class="position-absolute bottom-0 end-0 rounded-circle border border-3 border-white"
                                   style="width:32px;height:32px;background:#011835;color:#ffbb70;cursor:pointer;display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-camera" style="font-size:.85rem;"></i>
                            </label>
                        </div>
                        <input type="file" id="fotoInput" class="d-none" name="foto_perfil" accept="image/*">
                        <p class="text-muted small mt-2 mb-0">Clique na câmera para alterar a foto</p>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nome completo <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nome"
                               value="{{ old('nome', $autor->nome) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">E-mail <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email"
                               value="{{ old('email', $autor->email) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nova senha <span class="text-muted fw-normal">(opcional)</span></label>
                        <input type="password" class="form-control" name="password"
                               placeholder="Deixe em branco para manter a actual">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Telefone</label>
                        <input type="number" class="form-control" name="telefone"
                               value="{{ old('telefone', $autor->telefone) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Instituição <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="instituicao"
                               value="{{ old('instituicao', $autor->instituicao) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Área de actuação <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="area"
                               value="{{ old('area', $autor->area) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">País <span class="text-danger">*</span></label>
                        <select class="form-select" name="pais" required>
                            @foreach(['Angola','Brasil','Portugal','Moçambique','Outro'] as $p)
                                <option value="{{ $p }}" {{ old('pais', $autor->pais) == $p ? 'selected' : '' }}>
                                    {{ $p }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Cidade <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="cidade"
                               value="{{ old('cidade', $autor->cidade) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">ORCID <span class="text-muted fw-normal">(opcional)</span></label>
                        <input type="text" class="form-control" name="orcid"
                               value="{{ old('orcid', $autor->orcid) }}"
                               placeholder="0000-0000-0000-0000">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Mini currículo</label>
                        <textarea class="form-control" name="curriculo" rows="3"
                                  placeholder="Descreva brevemente a sua formação e experiência">{{ old('curriculo', $autor->curriculo) }}</textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn-custom btn-sm">
                        <i class="bi bi-floppy me-1"></i>Guardar alterações
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('fotoInput').addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => document.getElementById('previewFoto').src = e.target.result;
            reader.readAsDataURL(file);
        }
    });
</script>

@endsection
