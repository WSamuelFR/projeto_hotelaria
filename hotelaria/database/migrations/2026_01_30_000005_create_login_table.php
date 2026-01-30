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
    Schema::create('login', function (Blueprint $table) {
        $table->id();
        $table->string('cadastro', 14)->nullable();
        $table->foreign('cadastro')->references('cpf_cnpj')->on('cadastro');
        $table->integer('empresa')->nullable();
        $table->string('senha');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('login');
    }
};
