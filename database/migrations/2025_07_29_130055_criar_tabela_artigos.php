<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('artigos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('autor_id')->constrained('autors')->onDelete('cascade');
            $table->foreignId('edicao_id')->nullable()->constrained('edicoes')->onDelete('cascade');
            $table->foreignId('revisor_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('editor_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('titulo');
            $table->text('resumo');
            $table->string('palavras');
            $table->string('keywords')->nullable();
            $table->string('area');
            $table->string('autor_nome');
            $table->string('autor_email');
            $table->text('coautores')->nullable();
            $table->string('manuscrito');
            $table->string('artigo_revisado')->nullable();
            $table->string('carta')->nullable();
            $table->json('outros')->nullable();
            $table->boolean('originalidade')->default(false);
            $table->date('data_submissao')->nullable();
            $table->date('data_publicacao')->nullable();
            $table->enum('status', ['Aceito', 'Avaliação', 'Rejeitado', 'Publicado', 'submetido', 'revisão', 'revisado', 'editado']);
            $table->text('introducao')->nullable();
            $table->text('metodos')->nullable();
            $table->text('resultados')->nullable();
            $table->text('discussao')->nullable();
            $table->text('consideracoes_finais')->nullable();
            $table->text('agradecimentos')->nullable();
            $table->text('referencias')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
