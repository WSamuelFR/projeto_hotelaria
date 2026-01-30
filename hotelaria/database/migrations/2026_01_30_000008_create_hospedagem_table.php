<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('hospedagem', function (Blueprint $table) {
        $table->id('hospedagem_id');
        $table->foreignId('reserva')->nullable()->constrained('reserva', 'reserva_id');
        $table->foreignId('hospedes')->nullable()->constrained('cadastro', 'cadastro_id');
        $table->foreignId('quarto')->nullable()->constrained('quarto', 'quarto_id');
        
        $table->date('data_checkin');
        $table->date('data_checkout');
        $table->decimal('total', 10, 2);
        $table->longText('observacoes')->nullable();
        $table->enum('situacao', ['ativa', 'encerrada'])->nullable();
        $table->string('usuario_responsavel', 100);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hospedagem');
    }
};
