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

        Schema::create('cliente', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('uuid_generate_v4()'));
            $table->string('nombre_cliente', 100);
            $table->string('correo_cliente', 150);
            $table->string('empresa', 100)->nullable();
            $table->string('tipo_proyecto', 80)->nullable(); // 'Desarrollo de API', 'Diseño de BD', 'Despliegue'
            $table->string('presupuesto_estimado', 50)->nullable();
            $table->text('mensaje');
            $table->foreignId('estatus_id')->constrained('estatus')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cliente');
    }
};
