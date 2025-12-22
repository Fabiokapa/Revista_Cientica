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
        Schema::create('edicoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('revista_id')->constrained('revistas')->onDelete('cascade');
            $table->string('volume')->nullable();
            $table->string('volume_numero')->nullable();
            $table->string('numero')->nullable();
            $table->string('destaque')->nullable();
            $table->year('ano');
            $table->string('mes')->nullable();
            $table->date('data_publicacao')->nullable();
            $table->string('banner_edicao')->nullable();
            $table->enum('status', ['passada', 'presente']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('edicaos');
    }
};
