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
    Schema::create('empresa', function (Blueprint $table) {
        $table->id('id_empresa');
        $table->foreignId('endereco')->nullable()->constrained('endereco', 'endereco_id');
        // Usando o CPF/CNPJ como referência
        $table->string('cadastro', 14);
        $table->foreign('cadastro')->references('cpf_cnpj')->on('cadastro');
        
        $table->date('data_fundacao')->nullable();
        $table->string('telefone_comercial', 20)->nullable();
        $table->timestamps(); // Substitui o created_at manual
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empresa');
    }
};
