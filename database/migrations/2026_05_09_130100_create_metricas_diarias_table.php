<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('metricas_diarias', function (Blueprint $table) {
            $table->id();
            $table->date('data')->unique();
            $table->unsignedInteger('total_acessos')->default(0);
            $table->unsignedInteger('total_downloads')->default(0);
            $table->unsignedInteger('total_citacoes')->default(0);
            $table->unsignedInteger('total_artigos_publicados')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metricas_diarias');
    }
};
