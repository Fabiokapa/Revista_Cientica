<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Autor\AuthController;
use App\Http\Controllers\Autor\AutorPasswordController;
use App\Http\Controllers\{
    ProfileController,
    InicialController,
    AutorController,
    ArtigoController,
    EdicaoController,
    RevisorController,
    revistaController,
    UsuarioController,
    PainelController,
    AvaliacaoController,
    SubmissaoController,
    PainelAutorController,
    NotificacoesController,
    ContatoController,
    IndexadorController
};

Route::get('/', function () {
return view('welcome');
}); 

/*
|--------------------------------------------------------------------------
| Rotas para administradores
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/painel', [PainelController::class, 'dashboard'])
        ->name('painel.admin.dashboard');
});

/*
    |--------------------------------------------------------------------------
    | Rotas Públicas (sem autenticação)
    |--------------------------------------------------------------------------
 */
Route::redirect('/', '/index');
Route::get('/', [InicialController::class, 'index'])->name('site.index');

Route::get('/edicoes', [InicialController::class, 'edicoes'])->name('site.edicoes');

Route::get('/indexacacao_metricas', [InicialController::class, 'indexacao_metricas'])->name('site.indexacacao_metricas');

Route::get('/edicao/{id}', [InicialController::class, 'edicao'])->name('site.edicao');

Route::get('/editorial/{id}', [InicialController::class, 'editorial'])->name('site.editorial');

Route::get('/artigo/{id}', [InicialController::class, 'artigo'])->name('site.artigo');

Route::get('/artigo/{id}/download', [InicialController::class, 'downloadArtigo'])->name('site.artigo.download');

Route::get('/buscar', [InicialController::class, 'buscar'])->name('site.buscar');

Route::get('/sobre_equipa_editoral', [InicialController::class, 'equipa_editoral'])
->name('site.sobre_equipa_editoral');

Route::get('/sobre_revista', [InicialController::class, 'sobre'])->name('site.sobre_revista');

Route::get('/normas_autores', [InicialController::class, 'normas_autores'])
->name('site.normas_autores');

Route::get('/contacto', [InicialController::class, 'contacto'])->name('site.contacto');

Route::post('/contato', [ContatoController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contacto.store');

Route::get('/politica_acesso_aberto_direito', [InicialController::class, 'politica_acesso'])
->name('site.politica_acesso_aberto_direito');

Route::get('/artigos/busca', [InicialController::class, 'buscar_artigo'])->name('site.buscar_artigo');


/*
|--------------------------------------------------------------------------
| Rotas Públicas (sem autenticação) Entrar no sistema  ###AURTOR
|--------------------------------------------------------------------------
 */
Route::get('/entrar', [InicialController::class, 'entrar'])->name('site.entrar');
Route::get('/autor', [AutorController::class, 'create'])->name('site.autor');
Route::post('/autor/cadastrar', [AutorController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('autor.store');

// Recuperação de senha para autores
Route::middleware('guest:autor')->group(function () {
    Route::get('/autor/forgot-password', [AutorPasswordController::class, 'showForgotForm'])
        ->name('autor.password.request');
    Route::post('/autor/forgot-password', [AutorPasswordController::class, 'sendResetLink'])
        ->middleware('throttle:5,1')
        ->name('autor.password.email');
    Route::get('/autor/reset-password/{token}', [AutorPasswordController::class, 'showResetForm'])
        ->name('autor.password.reset');
    Route::post('/autor/reset-password', [AutorPasswordController::class, 'resetPassword'])
        ->name('autor.password.store');
});


/*
|--------------------------------------------------------------------------
| Painel de Autores Autenticados
|--------------------------------------------------------------------------
*/
Route::post('/entrar', [AuthController::class, 'login'])
    ->middleware('throttle:6,1')
    ->name('login.submit');

Route::middleware('auth:autor')->group(function () {
    Route::get('/autor/dashboard', [PainelAutorController::class, 'dashboard'])
    ->name('painel.painel_autor.dashboard');

    Route::get('/autor/minhas_submissoes', [PainelAutorController::class, 'index'])
    ->name('painel.painel_autor.minhas_submicoes');

    /*
    |--------------------------------------------------------------------------
    | submissão
    |--------------------------------------------------------------------------
    */
    Route::get('/autor/submissao', [SubmissaoController::class, 'create'])
        ->name('painel.painel_autor.submissao');

    // Rota para editar submissão
    Route::get('/autor/submissao/{id}/editar', [SubmissaoController::class, 'edit'])
        ->name('painel.painel_autor.editar_sub');
        
    // Rota para atualizar submissão
    Route::put('/autor/submissao/{id}/', [SubmissaoController::class, 'update'])
        ->name('submissao.update');

    // Rota para enviar artigos
    Route::post('/artigos/enviar', [ArtigoController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('autor.submissao');
    
    // Rota para ver detalhes da submissão
    Route::get('/autor/detalhes_artigo/{id}', [PainelAutorController::class, 'show'])
    ->name('painel.painel_autor.detalhes_submissao');

    Route::get('/autor/artigos/{id}/pdf/{tipo}', [ArtigoController::class, 'servirPdf'])->name('autor.artigos.pdf');

    Route::get('/autor/{id}/perfil', [PainelAutorController::class, 'edit'])
        ->name('painel.painel_autor.perfil');

    Route::put('/autor/{id}/editar', [PainelAutorController::class, 'update'])
    ->name('autor.update');

    Route::delete('/deletar_artigo/{id}', [PainelAutorController::class, 'destroy'])
    ->name('deletar_artigo.destroy');

    Route::post('/autor/logout', [AuthController::class, 'logout'])->name('autor.logout');

    /*
    |--------------------------------------------------------------------------
    | Notificações do autor
    |--------------------------------------------------------------------------
    */
    Route::get('/autor/notificacoes', [NotificacoesController::class, 'todasDoAutor'])
        ->name('autor.notificacoes.todas');
    Route::get('/autor/notificacoes/{id}/ler', [NotificacoesController::class, 'marcarComoLida'])
        ->name('autor.notificacoes.ler');
    Route::post('/autor/notificacoes/ler-todas', [NotificacoesController::class, 'marcarTodasComoLidas'])
        ->name('autor.notificacoes.lerTodas');

    /*
    |--------------------------------------------------------------------------
    | Filtros de submissão
    |--------------------------------------------------------------------------
    */
    Route::prefix('painel')->group(function () {
        Route::get('/autor/submissao/revisao', [PainelAutorController::class, 'SubmissaoRevisao'])
            ->name('painel.painel_autor.submissao_revisao');

        Route::get('/autor/submissao/rejeitados', [PainelAutorController::class, 'SubmissaoRejeitadas'])
            ->name('painel.painel_autor.submissao_rejeitados');

        Route::get('/autor/submissao/aprovadas', [PainelAutorController::class, 'SubmissaoAprovadas'])
            ->name('painel.painel_autor.submissao_aprovadas');

        Route::get('/autor/submissao/editar_artigo/{id}', [PainelAutorController::class, 'SubmissaoEditarArtigo'])
            ->name('painel.painel_autor.editar_submissao');

        #Actualizar submissão revisão 
        Route::put('autor/submissao/{id}', [PainelAutorController::class, 'SubmissaoActualizar'])->name('autor.submissao.SubmissaoActualizar');
    });
});


Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');



    /*
    |--------------------------------------------------------------------------
    | Rotas de usuarios
    |--------------------------------------------------------------------------
    */
    Route::get('/painel/usuario', [UsuarioController::class, 'index'])->name('painel.usuario.index')->middleware('check.tipo:editor_chefe');
    Route::get('/painel/usuario/registrar', [UsuarioController::class, 'create'])->name('painel.usuario.create')->middleware('check.tipo:editor_chefe');
    Route::post('/usuario', [UsuarioController::class, 'store'])->name('usuario.store')->middleware('check.tipo:editor_chefe');
    Route::put('/usuario/{id}/editar', [UsuarioController::class, 'update'])->name('usuario.update')->middleware('check.tipo:editor_chefe');
    Route::get('/usuario/{id}/detalhes', [UsuarioController::class, 'show'])->name('painel.usuario.show')->middleware('check.tipo:editor_chefe');
    Route::delete('/usuario/{id}', [UsuarioController::class, 'destroy'])->name('usuario.destroy')->middleware('check.tipo:editor_chefe');




    /*
    |--------------------------------------------------------------------------
    | Rotas configuração de revista
    |--------------------------------------------------------------------------
    */
    Route::get('/painel/revista', [revistaController::class, 'index'])->name('painel.revista.index');
    Route::post('/painel/revista', [revistaController::class, 'store'])->name('revista.store')->middleware('check.tipo:editor_chefe');




    /*
    |--------------------------------------------------------------------------
    | Rotas submissão de edições
    |--------------------------------------------------------------------------
    */
    Route::get('/painel/edicoes', [EdicaoController::class, 'index'])->name('edicoes.index');
    Route::get('/painel/edicoes/registrar', [EdicaoController::class, 'create'])->name('edicoes.create')->middleware('check.tipo:editor_chefe');
    Route::post('/edicoes', [EdicaoController::class, 'store'])->name('edicoes.store')->middleware('check.tipo:editor_chefe');
    Route::get('/painel/edicoes/{id}/detalhes', [EdicaoController::class, 'show'])->name('edicoes.show')->middleware('check.tipo:editor_chefe');
    Route::put('/edicoes/{id}', [EdicaoController::class, 'update'])->name('edicoes.update')->middleware('check.tipo:editor_chefe');
    Route::delete('/edicoes/{id}', [EdicaoController::class, 'destroy'])->name('edicoes.destroy')->middleware('check.tipo:editor_chefe');




    /*
    |--------------------------------------------------------------------------
    | Rotas de revisores
    |--------------------------------------------------------------------------
    */
    Route::get('/painel/revisores', [RevisorController::class, 'index'])->name('revisores.index')->middleware('check.tipo:editor_chefe');
    Route::get('/painel/revisores/registrar', [RevisorController::class, 'create'])->name('revisores.create')->middleware('check.tipo:editor_chefe');
    Route::post('/revisores', [RevisorController::class, 'store'])->name('revisores.store')->middleware('check.tipo:editor_chefe');
    Route::put('/revisores/{id}', [RevisorController::class, 'update'])->name('revisores.update')->middleware('check.tipo:editor_chefe');
    Route::delete('/revisores/{id}', [RevisorController::class, 'destroy'])->name('revisores.destroy')->middleware('check.tipo:editor_chefe');




    /*
    |--------------------------------------------------------------------------
    | Rotas de autor
    |--------------------------------------------------------------------------
    */
    Route::get('/painel/autor', [AutorController::class, 'index_admin'])->name('painel.autor.index')->middleware('check.tipo:editor_chefe');;
    Route::get('/painel/autor/resgistrar', [AutorController::class, 'create_admin'])->name('painel.autor.create')->middleware('check.tipo:editor_chefe');
    //Route::post('/autor', [AutorController::class, 'store'])->name('autor.store')->middleware('check.tipo:editor_chefe');
    
    Route::get('/autor/{id}/edit', [AutorController::class, 'edit'])->name('autor.edit')->middleware('check.tipo:editor_chefe');

    Route::put('/painel/autor/{id}/editar', [AutorController::class, 'update'])->name('painel.autor.update')->middleware('check.tipo:editor_chefe');
    Route::get('/autor/{id}/detalhes', [AutorController::class, 'show_admin'])->name('autor.show')->middleware('check.tipo:editor_chefe');
    Route::delete('/autor/{id}', [AutorController::class, 'destroy'])->name('autor.destroy')->middleware('check.tipo:editor_chefe');




    /*
    |--------------------------------------------------------------------------
    | Rotas de  artigos
    |--------------------------------------------------------------------------
    */

    Route::put('/artigos/{id}', [ArtigoController::class, 'update'])->name('artigos.update');

    Route::get('/painel/artigos', [ArtigoController::class, 'index'])->name('artigos.index');

    Route::post('/painel/artigo/registrar', [ArtigoController::class, 'create'])->name('artigos.create');

    Route::post('/atribuir-revisor/artigos/{id}', [ArtigoController::class, 'atribuirRevisor'])->name('artigos.atribuirRevisor');

    Route::post('/atribuir-editor/artigos/{id}', [ArtigoController::class, 'atribuirEditor'])->name('artigos.atribuirEditor');

    Route::post('/atribuir-revisor-externo/artigos/{id}', [ArtigoController::class, 'atribuirRevisorExterno'])->name('artigos.atribuirRevisorExterno');

    Route::get('/artigos/{id}/detalhes', [ArtigoController::class, 'show'])->name('artigos.show');

    Route::get('/artigos/{id}/pdf/{tipo}', [ArtigoController::class, 'servirPdf'])->name('artigos.pdf');

    Route::get('/artigos/{id}/editar', [ArtigoController::class, 'edit'])->name('artigos.edit');

    Route::delete('/artigos/{id}', [ArtigoController::class, 'destroy'])->name('artigos.destroy');

    Route::post('/artigos/{id}/publicar', [ArtigoController::class, 'publicar'])
        ->middleware('check.tipo:editor_chefe')
        ->name('artigos.publicar');

    Route::put('/artigos/{id}/citacoes', [ArtigoController::class, 'atualizarCitacoes'])
        ->middleware('check.tipo:editor_chefe')
        ->name('artigos.citacoes.update');

    Route::post('/artigos/{id}/responder-convite', [ArtigoController::class, 'responderConvite'])
        ->name('artigos.responderConvite');




    /*
    |--------------------------------------------------------------------------
    | Rotas de avaliação
    |--------------------------------------------------------------------------
    */

    Route::prefix('painel')->group(function () {

        Route::get('/todas_avaliacoes', [AvaliacaoController::class, 'index'])
        ->name('painel.avaliacao.index');

        Route::put('/avaliacao/{id}', [AvaliacaoController::class, 'show'])
        ->name('painel.avaliacao.show');

        Route::post('/avaliacoes', [AvaliacaoController::class, 'store'])
        ->name('avaliacoes.store');

        Route::put('/avaliacoes/{avaliacao}', [AvaliacaoController::class, 'update'])
        ->name('avaliacoes.update');

        Route::get('/avaliacoes/status', [AvaliacaoController::class, 'listarPorStatus'])
            ->name('painel.avaliacoes.status');

        Route::get('/avaliacoes/avaliados-editor', [AvaliacaoController::class, 'artigosAvaliadosPorEditor'])
            ->name('painel.avaliacoes.avaliados-editor');

        Route::get('/avaliacao/{id}', [AvaliacaoController::class, 'AvaliacaoRevisor'])
        ->name('painel.avaliacao.avaliacao_revisor');

        Route::get('/avaliacao/editor/{id}', [AvaliacaoController::class, 'AvaliacaoEditor'])
            ->name('painel.avaliacao.avaliacao_editor');

        Route::get('/avaliacao/editor_chefe/{id}', [AvaliacaoController::class, 'AvaliacaoEditorChefe'])
            ->name('painel.avaliacao.avaliacao_edtor_chefe');

        Route::put('/painel/artigos/{id}/avaliacao', [AvaliacaoController::class, 'finalizar'])
            ->name('painel.avaliacao.finalizar');

        Route::put('/avaliacoes/edit/{id}', [AvaliacaoController::class, 'AvaliacaoEdit'])
        ->name('painel.avaliacao.AvaliacaoEdit');

        # Avaliações
        Route::get('/artigos/avaliacao', [AvaliacaoController::class, 'Artigos_em_Avaliacao'])
        ->name('painel.avaliacao.artigos_avaliacao');
    });


    /*
    |--------------------------------------------------------------------------
    | Avaliação revisor externo
    |--------------------------------------------------------------------------
    */
    Route::get('/avaliacao/revisor_externo/{id}', [AvaliacaoController::class, 'AvaliacaoRevisorExterno'])
        ->name('painel.avaliacao.avaliacao_revisorexterno');

    Route::post('/avaliacao/{artigo_id}', [AvaliacaoController::class, 'FinalizarAvaliacaoRevisorExterno'])
        ->name('avaliacao.FinalizarAvaliacaoRevisorExterno');

    Route::get('/avaliacao/{id}/detalhes', [AvaliacaoController::class, 'AvaliacaoRevisorEx'])->name('painel.avaliacao.show_avaliacao_ext');



    /*
    |--------------------------------------------------------------------------
    | Notificaçãoes
    |--------------------------------------------------------------------------
    */
    Route::get('/notificacoes/ler/{id}', [NotificacoesController::class, 'marcarComoLida'])
        ->name('notificacoes.ler')
        ->middleware('auth');


    Route::post('/notificacoes/ler-todas', [NotificacoesController::class, 'marcarTodasComoLidas'])
        ->name('notificacoes.lerTodas')->middleware('auth');


    /*
    |--------------------------------------------------------------------------
    | Rotas de indexadores
    |--------------------------------------------------------------------------
    */
    Route::get('/indexadores', [IndexadorController::class, 'index'])->name('painel.indexadores.index')->middleware('check.tipo:editor_chefe');
    Route::get('/indexadores/registar', [IndexadorController::class, 'create'])->name('painel.indexadores.create')->middleware('check.tipo:editor_chefe');
    Route::post('/indexadores', [IndexadorController::class, 'store'])->name('indexadores.store')->middleware('check.tipo:editor_chefe');
    Route::put('/indexadores/{id}', [IndexadorController::class, 'update'])->name('indexadores.update')->middleware('check.tipo:editor_chefe');
    Route::delete('/indexadores/{id}', [IndexadorController::class, 'destroy'])->name('indexadores.destroy')->middleware('check.tipo:editor_chefe');

});

require __DIR__.'/auth.php';
