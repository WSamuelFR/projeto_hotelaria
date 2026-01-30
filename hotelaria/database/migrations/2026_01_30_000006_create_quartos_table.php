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
    Schema::create('quartos', function (Blueprint $table) {
        $table->id('quarto_id');
        $table->integer('numero')->unique();
        $table->enum('room_type', ['ar-condicionado', 'ventilador']);
        $table->enum('room_status', ['livre', 'ocupado'])->default('livre');
        $table->enum('clean_status', ['limpo', 'sujo'])->default('limpo');
        $table->enum('bed_quantity', ['single', 'duplo', 'triplo', 'quaduplo']);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quartos');
    }
};
