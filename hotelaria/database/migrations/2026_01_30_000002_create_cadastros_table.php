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
        Schema::create('cadastros', function (Blueprint $table) {
            $table->id('cadastro_id');
            // Chave estrangeira para endereço
            $table->foreignId('endereco_id')->nullable()->constrained('enderecos', 'endereco_id')->onDelete('set null');

            $table->string('email', 100)->unique();
            $table->string('phone', 20);
            $table->string('full_name', 100)->nullable();
            $table->string('cpf_cnpj', 14)->unique()->nullable();
            $table->string('rg', 20)->unique()->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['masculino', 'feminino', 'outro'])->nullable();
            $table->enum('ethnicity', ['branco', 'negro', 'pardo', 'indigena'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cadastros');
    }
};
