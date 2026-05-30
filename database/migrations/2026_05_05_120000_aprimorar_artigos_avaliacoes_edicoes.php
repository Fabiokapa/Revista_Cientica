<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('artigos', function (Blueprint $table) {
            if (! Schema::hasColumn('artigos', 'deleted_at')) {
                $table->softDeletes();
            }
            $table->index('status');
            $table->index('data_submissao');
            $table->index('data_publicacao');
        });

        Schema::table('avaliacoes', function (Blueprint $table) {
            if (! Schema::hasColumn('avaliacoes', 'deleted_at')) {
                $table->softDeletes();
            }
            $table->index('veredito_revisor');
        });

        Schema::table('edicoes', function (Blueprint $table) {
            if (! Schema::hasColumn('edicoes', 'deleted_at')) {
                $table->softDeletes();
            }
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('artigos', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropIndex(['status']);
            $table->dropIndex(['data_submissao']);
            $table->dropIndex(['data_publicacao']);
        });

        Schema::table('avaliacoes', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropIndex(['veredito_revisor']);
        });

        Schema::table('edicoes', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropIndex(['status']);
        });
    }
};
