<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('avaliacoes', function (Blueprint $table) {
            $table->boolean('current')->default(true)->after('status');
            $table->index(['artigo_id', 'current']);
        });

        Schema::table('avaliacao_revisor_externo', function (Blueprint $table) {
            $table->boolean('current')->default(true)->after('status');
            $table->index(['artigo_id', 'current']);
        });
    }

    public function down(): void
    {
        Schema::table('avaliacoes', function (Blueprint $table) {
            $table->dropIndex(['artigo_id', 'current']);
            $table->dropColumn('current');
        });

        Schema::table('avaliacao_revisor_externo', function (Blueprint $table) {
            $table->dropIndex(['artigo_id', 'current']);
            $table->dropColumn('current');
        });
    }
};
