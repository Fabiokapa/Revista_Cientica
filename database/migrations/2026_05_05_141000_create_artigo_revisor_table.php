<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artigo_revisor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('artigo_id')->constrained('artigos')->cascadeOnDelete();
            $table->foreignId('revisor_id')->constrained('users')->cascadeOnDelete();
            $table->enum('tipo', ['interno', 'externo']);
            $table->boolean('aceitou_revisao')->nullable();
            $table->boolean('declarou_sem_conflito')->nullable();
            $table->timestamp('data_atribuicao')->useCurrent();
            $table->timestamp('data_resposta')->nullable();
            $table->timestamps();

            $table->unique(['artigo_id', 'revisor_id', 'tipo']);
            $table->index(['artigo_id', 'tipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artigo_revisor');
    }
};
