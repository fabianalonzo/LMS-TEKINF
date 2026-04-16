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
        Schema::create('intentos_evaluaciones', function (Blueprint $table) {
            $table->id('id');
            $table->foreignId('evaluaciones_id')->constrained('evaluaciones');
            $table->foreignId('matriculas_id')->constrained('matriculas');
            $table->integer('puntaje')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intentos_evaluaciones');
    }
};
