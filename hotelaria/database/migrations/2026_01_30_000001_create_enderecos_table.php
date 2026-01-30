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
        Schema::create('enderecos', function (Blueprint $table) {
            $table->id('endereco_id'); // INT AUTO_INCREMENT PRIMARY KEY
            $table->string('tipo_endereco', 50)->default('principal');
            $table->string('current_country', 50);
            $table->string('state', 50);
            $table->string('city', 50);
            $table->string('neighborhood', 50);
            $table->string('street', 50);
            $table->string('address_number', 50);
            $table->string('cep', 14)->nullable();
            $table->timestamps(); // Cria created_at e updated_at automaticamente
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enderecos');
    }
};
