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
        Schema::create('avaliacao_revisor_externo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('artigo_id')->constrained('artigos')->onDelete('cascade');
            $table->foreignId('revisor_externo_id')->constrained('users')->onDelete('cascade');
            $table->text('comentario')->nullable();
            $table->tinyInteger('criterio_originalidade')->nullable(); // nota de 1 a 5
            $table->tinyInteger('criterio_relevancia')->nullable();   // nota de 1 a 5
            $table->tinyInteger('criterio_clareza')->nullable();      // nota de 1 a 5
            $table->enum('status', ['aceito', 'rejeitado', 'revisao'])->default('revisao');
            $table->decimal('nota_final', 5, 2)->nullable(); // nota de 0 a 10
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('avaliacao_revisor_externo');
    }
};
