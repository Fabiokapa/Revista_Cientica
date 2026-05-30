<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coautores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('artigo_id')->constrained('artigos')->cascadeOnDelete();
            $table->string('nome');
            $table->string('email');
            $table->string('orcid')->nullable();
            $table->string('instituicao')->nullable();
            $table->unsignedTinyInteger('ordem')->default(1);
            $table->boolean('autor_correspondente')->default(false);
            $table->timestamps();

            $table->index(['artigo_id', 'ordem']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coautores');
    }
};
