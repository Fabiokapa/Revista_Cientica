@extends('layouts.app_site')

@section('normas_autores')

<main class="main">
    <section class="section">
        <div class="container">

            <h2 class="mb-2" style="color:#ffbb70;">Normas de submissão dos manuscritos</h2>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-5">
                    <li class="breadcrumb-item"><a href="{{ route('site.index') }}">Início</a></li>
                    <li class="breadcrumb-item active" aria-current="page" style="color:#011835;">Normas para autores</li>
                </ol>
            </nav>

            <style>
                .norma-card {
                    background: #fff;
                    border-left: 4px solid #ffbb70;
                    border-radius: 0 8px 8px 0;
                    padding: 24px 28px;
                    margin-bottom: 24px;
                    box-shadow: 0 1px 4px rgba(0,0,0,.06);
                }
                .norma-card h4 {
                    color: #011835;
                    font-size: 1.05rem;
                    font-weight: 700;
                    margin: 0 0 12px;
                    display: flex;
                    align-items: center;
                    gap: 8px;
                }
                .norma-card h4 .badge-num {
                    background: #011835;
                    color: #ffbb70;
                    font-size: .75rem;
                    border-radius: 50%;
                    width: 24px;
                    height: 24px;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    flex-shrink: 0;
                }
                .norma-card ul { padding-left: 20px; margin: 0; }
                .norma-card ul li { margin-bottom: 6px; color: #344054; font-size: .95rem; }
                .norma-card p { color: #344054; font-size: .95rem; margin-bottom: 8px; }
                .norma-card p:last-child { margin-bottom: 0; }

                .tipo-card {
                    border: 1px solid #e9ecef;
                    border-radius: 8px;
                    padding: 18px 20px;
                    margin-bottom: 12px;
                    background: #fafafa;
                }
                .tipo-card strong { color: #011835; }

                .fase-timeline { list-style: none; padding: 0; margin: 0; }
                .fase-timeline li {
                    display: flex;
                    gap: 16px;
                    padding-bottom: 20px;
                    position: relative;
                }
                .fase-timeline li:not(:last-child)::before {
                    content: '';
                    position: absolute;
                    left: 15px;
                    top: 32px;
                    bottom: 0;
                    width: 2px;
                    background: #e9ecef;
                }
                .fase-num {
                    width: 32px;
                    height: 32px;
                    border-radius: 50%;
                    background: #011835;
                    color: #ffbb70;
                    font-size: .8rem;
                    font-weight: 700;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    flex-shrink: 0;
                }
                .fase-body strong { color: #011835; display: block; margin-bottom: 4px; }
                .fase-body p { color: #344054; font-size: .9rem; margin: 0; }

                .alert-norma {
                    background: #fff8ee;
                    border: 1px solid #ffbb70;
                    border-radius: 8px;
                    padding: 16px 20px;
                    color: #344054;
                    font-size: .9rem;
                    display: flex;
                    gap: 10px;
                    align-items: flex-start;
                    margin-bottom: 24px;
                }
                .alert-norma i { color: #ffbb70; font-size: 1.1rem; flex-shrink: 0; margin-top: 2px; }
            </style>

            <!-- Aviso geral -->
            <div class="alert-norma">
                <i class="bi bi-info-circle-fill"></i>
                <div>
                    Ao encaminhar o manuscrito, as informações que permitem a identificação dos autores
                    nas propriedades do ficheiro <strong>word.doc</strong> devem ser apagadas.
                    Artigos com mais de <strong>4 autores</strong> serão automaticamente rejeitados.
                </div>
            </div>

            <!-- 1. Apresentação -->
            <div class="norma-card">
                <h4><span class="badge-num">1</span> Apresentação dos manuscritos</h4>
                <ul>
                    <li>O título deve ser apresentado em <strong>2 idiomas</strong>: Português (negrito, centralizado, tamanho 12) e Inglês (normal, centralizado, tamanho 12).</li>
                    <li>O texto do artigo <strong>não deve identificar os autores</strong> — nem no corpo do texto nem nas propriedades do ficheiro.</li>
                </ul>
            </div>

            <!-- 2. Resumo -->
            <div class="norma-card">
                <h4><span class="badge-num">2</span> Resumo e abstract</h4>
                <ul>
                    <li>O resumo deve ser escrito em dois idiomas: <strong>Português</strong> (resumo) e <strong>Inglês</strong> (abstract).</li>
                    <li>Título do resumo: tamanho 12, negrito, justificado, espaçamento simples (1,5).</li>
                    <li>Texto: Times New Roman, tamanho 12, justificado, espaçamento simples, <strong>máximo de 250 palavras</strong>.</li>
                    <li>Acompanhado de <strong>palavras-chave</strong>: máximo de 4, separadas por vírgula. Não usar siglas ou abreviaturas no resumo ou no título.</li>
                </ul>
            </div>

            <!-- 3. Estrutura e formatação -->
            <div class="norma-card">
                <h4><span class="badge-num">3</span> Estrutura e formatação</h4>
                <ul>
                    <li>Formato Word, <strong>Times New Roman, tamanho 12, espaçamento 1,5</strong>.</li>
                    <li>Margens: <strong>2,5 cm</strong> em todos os lados (superior, inferior, direita e esquerda).</li>
                    <li>Estrutura obrigatória: <strong>Introdução</strong> (sem subtópicos) → <strong>Enquadramento teórico</strong> (com subtópicos) → <strong>Método</strong> (participantes, instrumentos/materiais e procedimentos) → <strong>Resultados</strong> → <strong>Discussão</strong> (incluindo a conclusão) → <strong>Referências</strong>.</li>
                    <li><strong>Tabelas</strong>: inseridas no corpo do texto, numeradas sequencialmente, com indicação de fonte e/ou autoria.</li>
                    <li><strong>Gráficos</strong>: mesma orientação das tabelas; enviar também em Excel.</li>
                    <li><strong>Figuras, fotos e ilustrações</strong>: numeradas sequencialmente, enviadas em alta resolução em arquivos separados.</li>
                    <li>Na primeira menção de siglas ou abreviaturas indicar a equivalência por extenso.</li>
                </ul>
            </div>

            <!-- 4. Extensão -->
            <div class="norma-card">
                <h4><span class="badge-num">4</span> Extensão dos manuscritos</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle mb-0" style="font-size:.9rem;">
                        <thead style="background:#011835;color:#ffbb70;">
                            <tr>
                                <th class="px-3 py-2">Secção</th>
                                <th class="px-3 py-2">Extensão</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="px-3">Dossiê e Artigos</td>
                                <td class="px-3">35.000 – 45.000 caracteres com espaço (inclui resumo, abstract, notas de rodapé e máx. 3 pág. de bibliografia)</td>
                            </tr>
                            <tr>
                                <td class="px-3">Relatos e reflexões</td>
                                <td class="px-3">10.000 – 20.000 caracteres com espaço</td>
                            </tr>
                            <tr>
                                <td class="px-3">Resenhas, teses e dissertações</td>
                                <td class="px-3">Até 3.500 caracteres com espaço</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 5. Tipos de textos -->
            <div class="norma-card">
                <h4><span class="badge-num">5</span> Tipos de textos publicados</h4>

                <div class="tipo-card">
                    <strong>Artigos originais</strong> <span class="text-muted small">(15–25 laudas)</span>
                    <p class="mt-1 mb-0">Pesquisas teóricas (revisão narrativa ou meta-análise) ou empíricas (qualitativas ou quantitativas) sobre questões sociais. Estrutura: Introdução → Enquadramento teórico → Método → Resultados → Discussão → Referências.</p>
                </div>

                <div class="tipo-card">
                    <strong>Artigos teóricos</strong> <span class="text-muted small">(15–25 laudas)</span>
                    <p class="mt-1 mb-0">Análises críticas de temas actuais. Estrutura variável, mas obrigatório: Introdução (pode ter subtópicos) → Desenvolvimento (temas e subtemas) → Conclusão.</p>
                </div>

                <div class="tipo-card">
                    <strong>Artigos de revisão</strong> <span class="text-muted small">(15–25 laudas)</span>
                    <p class="mt-1 mb-0">Baseados em revisão da literatura e estado da arte. Estrutura: Introdução → Revisão da literatura (com subtópicos) → Método → Resultados → Discussão → Referências.</p>
                </div>

                <div class="tipo-card">
                    <strong>Artigos de estudos de caso</strong> <span class="text-muted small">(15–25 laudas)</span>
                    <p class="mt-1 mb-0">Estrutura: Introdução → Enquadramento teórico → Método (caracterização do caso, avaliação e intervenção) → Resultados → Discussão → Referências.</p>
                </div>

                <div class="tipo-card">
                    <strong>Relato de experiência laboratorial</strong> <span class="text-muted small">(12–25 laudas)</span>
                    <p class="mt-1 mb-0">Descreve experiência laboratorial com resultados relevantes ou inovadores, com indicação precisa das condições de realização.</p>
                </div>

                <div class="tipo-card">
                    <strong>Relato de experiência profissional</strong> <span class="text-muted small">(12–25 laudas)</span>
                    <p class="mt-1 mb-0">Experiência individual ou colectiva de proposta de intervenção, com contraponto teoria/prática e condições de realização.</p>
                </div>

                <div class="tipo-card mb-0">
                    <strong>Entrevista</strong> <span class="text-muted small">(5–15 laudas)</span>
                    <p class="mt-1 mb-0">Relato de entrevista com pesquisadores Nacionais e Internacionais de relevância científica. Avaliada pelo Conselho Editorial e Equipa Executiva.</p>
                </div>
            </div>

            <!-- 6. Citações e referências -->
            <div class="norma-card">
                <h4><span class="badge-num">6</span> Citações e referências bibliográficas</h4>
                <p>A <strong>Revista Científica Vanguarda Académica</strong> adopta as <strong>Normas de Publicação da APA 7ª Edição</strong> para citações e referências.</p>
                <p class="mb-0">Exemplo de referência bibliográfica:</p>
                <pre class="bg-light rounded p-3 mt-2 mb-0" style="font-size:.85rem;">Silva, J. P. (2020). <em>Fundamentos da educação moderna</em>. Editora Atlas.</pre>
            </div>

            <!-- 7. Processo de avaliação -->
            <div class="norma-card">
                <h4><span class="badge-num">7</span> Processo de avaliação</h4>
                <p>A avaliação é realizada por um Conselho editorial de especialistas, por <strong>duplo cego</strong>. A análise tem início após o preenchimento correcto de todos os campos requeridos na plataforma. Submissões incompletas não serão consideradas.</p>
                <p>Os textos podem ser redigidos em <strong>português ou inglês</strong>; a revista pode exigir tradução.</p>
                <p class="mb-3">A avaliação cega segue as directrizes: adequação do título ao conteúdo; relevância e coerência do texto; estrutura e qualidade do conteúdo; linguagem (ortografia, concordância, referências, coerência e coesão).</p>
                <p class="mb-3">Pareceres possíveis: <span class="badge bg-success">Aprovado</span> &nbsp; <span class="badge bg-warning text-dark">Aprovado com restrições</span> &nbsp; <span class="badge bg-danger">Rejeitado</span></p>

                <p class="fw-semibold mb-3" style="color:#011835;">5 fases do processo de avaliação:</p>
                <ul class="fase-timeline">
                    <li>
                        <span class="fase-num">1</span>
                        <div class="fase-body">
                            <strong>Triagem</strong>
                            <p>Verificação inicial da conformidade do artigo com as directrizes e normas da revista. Em caso negativo, o artigo é devolvido para adequação.</p>
                        </div>
                    </li>
                    <li>
                        <span class="fase-num">2</span>
                        <div class="fase-body">
                            <strong>Avaliação cega</strong>
                            <p>Avaliação por pares (simples ou double view). Em caso de indecisão ou empate, é chamado um terceiro avaliador. O resultado é comunicado aos autores com prazo para correcções, se necessário.</p>
                        </div>
                    </li>
                    <li>
                        <span class="fase-num">3</span>
                        <div class="fase-body">
                            <strong>Revisão</strong>
                            <p>Adequações de estrutura, texto ou conteúdo sugeridas pelos avaliadores ou revisores de texto.</p>
                        </div>
                    </li>
                    <li>
                        <span class="fase-num">4</span>
                        <div class="fase-body">
                            <strong>Edição</strong>
                            <p>Preparação final do texto pela equipa de edição para publicação no número ou fascículo da revista.</p>
                        </div>
                    </li>
                    <li>
                        <span class="fase-num">5</span>
                        <div class="fase-body">
                            <strong>Publicação</strong>
                            <p>O texto é disponibilizado publicamente no site da revista.</p>
                        </div>
                    </li>
                </ul>
            </div>

        </div>
    </section>
</main>

@endsection
