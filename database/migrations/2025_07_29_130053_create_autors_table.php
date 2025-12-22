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
        Schema::create('autors', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('email');
            $table->string('password');
            $table->string('telefone')->nullable();
            $table->string('instituicao');
            $table->string('pais');
            $table->string('cidade');
            $table->string('orcid')->nullable();
            $table->boolean('ativo')->default(false);
            $table->string('curriculo')->nullable();
            $table->string('area');
            $table->string('conflito');
            $table->boolean('termos')->default(false);
            $table->string('foto_perfil')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('autors');
    }
};
