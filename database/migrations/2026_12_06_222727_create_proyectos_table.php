<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('CREATE EXTENSION IF NOT EXISTS "uuid-ossp";');    

        Schema::create('proyectos', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('uuid_generate_v4()'));
            $table->string('titulo', 120);
            $table->string('slug', 140)->unique();
            $table->string('descripcion_corta', 255);
            $table->text('problema_resuelto');
            $table->text('detalles_arquitectura')->nullable();
            $table->string('metricas_clave', 255)->nullable();
            $table->string('url_repositorio', 255)->nullable();
            $table->string('url_demo', 255)->nullable();
            $table->string('url_documentacion_api', 255)->nullable();
            $table->boolean('es_destacado')->default(false)->index();
            $table->foreignId('estatus_id')->constrained('estatus')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};
