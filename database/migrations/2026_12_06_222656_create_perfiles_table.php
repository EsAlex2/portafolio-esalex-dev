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
        Schema::create('perfiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipo_documento_id')->constrained('tipo_documentos')->onDelete('cascade');
            $table->string('numero_documento', 15)->unique();
            $table->string('nombres', 150)->nullable();
            $table->string('apellidos', 150)->nullable();
            $table->string('razon_social', 255)->nullable();
            $table->string('titular', 150); 
            $table->string('ubicacion', 100)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('url_foto', 255)->nullable();
            $table->foreignId('estatus_id')->constrained('estatus')->onDelete('cascade');
            $table->string('url_curriculum', 255)->nullable();
            $table->string('correo', 150)->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfiles');
    }
};
