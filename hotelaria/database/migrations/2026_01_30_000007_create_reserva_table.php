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
    Schema::create('reserva', function (Blueprint $table) {
        $table->id('reserva_id');
        $table->string('cadastro', 14);
        $table->foreign('cadastro')->references('cpf_cnpj')->on('cadastro');
        
        $table->integer('quarto')->nullable();
        // Referenciando o número do quarto como no seu SQL
        $table->foreign('quarto')->references('numero')->on('quarto');
        
        $table->date('data_checkin');
        $table->date('data_checkout');
        $table->enum('situacao', ['pendente', 'cancelado'])->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reserva');
    }
};
