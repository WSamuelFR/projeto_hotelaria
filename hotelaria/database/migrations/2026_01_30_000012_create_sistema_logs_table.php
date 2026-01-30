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
        Schema::create('sistema_logs', function (Blueprint $table) {
            $table->id('log_id');
            $table->foreignId('cadastro_id')->constrained('cadastro', 'cadastro_id');
            $table->string('acao', 50);
            $table->text('detalhes')->nullable();
            $table->string('ip_origem', 45)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sistema_logs');
    }
};
