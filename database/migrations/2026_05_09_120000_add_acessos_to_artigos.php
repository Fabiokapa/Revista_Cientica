<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('artigos', function (Blueprint $table) {
            if (! Schema::hasColumn('artigos', 'acessos')) {
                $table->unsignedInteger('acessos')->default(0)->after('status');
                $table->index('acessos');
            }
        });
    }

    public function down(): void
    {
        Schema::table('artigos', function (Blueprint $table) {
            if (Schema::hasColumn('artigos', 'acessos')) {
                $table->dropIndex(['acessos']);
                $table->dropColumn('acessos');
            }
        });
    }
};
