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
        Schema::create('hospedagem_acompanhantes', function (Blueprint $table) {
            $table->id('acompanhantes_id');
            
            // Chave estrangeira para a hospedagem principal
            $table->foreignId('hospedagem_id')
                  ->constrained('hospedagem', 'hospedagem_id')
                  ->onDelete('cascade');
            
            // Chave estrangeira para o cadastro do acompanhante
            $table->foreignId('cadastro_id')
                  ->constrained('cadastro', 'cadastro_id')
                  ->onDelete('cascade');
            
            $table->timestamps();
        });
    
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hospedagem_acompanhantes');
    }
};
