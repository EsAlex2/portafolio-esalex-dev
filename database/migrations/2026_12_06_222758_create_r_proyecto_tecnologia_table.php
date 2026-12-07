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
        Schema::create('r_proyecto_tecnologia', function (Blueprint $table) {
            $table->foreignUuid('proyecto_id')
                  ->constrained('proyectos')
                  ->cascadeOnDelete();
            $table->foreignId('tecnologia_id')
                  ->constrained('tecnologias')
                  ->cascadeOnDelete();

            $table->primary(['proyecto_id', 'tecnologia_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('r_proyecto_tecnologia');
    }
};
