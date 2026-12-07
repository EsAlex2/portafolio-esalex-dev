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
        Schema::create('social', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perfil_id')
                  ->constrained('perfiles')
                  ->cascadeOnDelete();
            $table->string('plataforma', 50); // 'GitHub', 'LinkedIn', 'Postman'
            $table->string('url', 255);
            $table->integer('orden_visualizacion')->default(0);
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social');
    }
};
