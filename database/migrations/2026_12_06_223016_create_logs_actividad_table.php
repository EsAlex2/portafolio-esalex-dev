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

        Schema::create('logs_actividad', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('uuid_generate_v4()'));
            
            // Clasificación del evento
            $table->string('nivel', 20)->default('info')->index(); // 'info', 'advertencia', 'error', 'critico', 'auditoria'
            $table->string('accion', 100)->index(); // Ej: 'prospecto.creado', 'proyecto.actualizado', 'api.error_validacion'
            $table->text('descripcion');

            // Relación polimórfica opcional (ej: Proyecto con UUID o Experiencia con ID entero)
            $table->string('entidad_tipo', 100)->nullable(); // Ej: 'App\Models\Proyecto'
            $table->string('entidad_id', 36)->nullable(); // String(36) soporta tanto UUID como IDs numéricos

            // Contexto HTTP y del cliente
            $table->string('metodo_http', 10)->nullable(); // 'GET', 'POST', 'PUT', 'DELETE'
            $table->string('ruta_url', 255)->nullable();
            $table->smallInteger('codigo_estado')->nullable(); // 200, 201, 422, 500
            $table->ipAddress('direccion_ip')->nullable();
            $table->string('agente_usuario', 255)->nullable();
            $table->jsonb('metadatos')->nullable(); // Ej: campos modificados, payload de error, tiempo de respuesta
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logs_actividad');
    }
};
