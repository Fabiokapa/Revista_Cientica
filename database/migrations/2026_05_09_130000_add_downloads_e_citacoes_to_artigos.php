<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('artigos', function (Blueprint $table) {
            if (! Schema::hasColumn('artigos', 'downloads')) {
                $table->unsignedInteger('downloads')->default(0)->after('acessos');
                $table->index('downloads');
            }
            if (! Schema::hasColumn('artigos', 'citacoes')) {
                $table->unsignedInteger('citacoes')->default(0)->after('downloads');
                $table->index('citacoes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('artigos', function (Blueprint $table) {
            if (Schema::hasColumn('artigos', 'downloads')) {
                $table->dropIndex(['downloads']);
                $table->dropColumn('downloads');
            }
            if (Schema::hasColumn('artigos', 'citacoes')) {
                $table->dropIndex(['citacoes']);
                $table->dropColumn('citacoes');
            }
        });
    }
};
