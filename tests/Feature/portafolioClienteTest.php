<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class portafolioClienteTest extends TestCase
{
    /**
     * A basic feature test example.
     */

    use RefreshDatabase;

    protected int $estatus_nuevo_id;


    protected function setUp(): void
    {
        parent::setUp();

        $this->estatus_nuevo_id = DB::table('estatus')->insertGetId([
            'nombre' => 'Nuevo',
            'descripcion' => 'Estatus para proyectos nuevos',
            'color' => '#0051ff',
            'modulo_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_cliente_envia_solicitud_de_proyecto(): void
    {
        $logs_id = (string) Str::uuid();

        $payload = [
            'nombre_cliente' => 'John Doe',
            'correo_cliente' => 'jondoe@example.com',
            'empresa' => 'Tecnologies Doe inc',
            'tipo_proyecto' => 'Desarrollo de API',
            'presupuesto_estimado' => '$5000',
            'mensaje' => 'Estoy interesado en desarrollar una API para mi empresa.',
            'estatus_id' => $this->estatus_nuevo_id,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $response = $this->postJson('/api/cliente', $payload);
        $response->assertStatus(201);

        $this->assertDatabaseHas('cliente', [
            'nombre_cliente' => 'John Doe',
            'correo_cliente' => 'jondoe@example.com',
            'empresa' => 'Tecnologies Doe inc',
        ]);


        $this->assertDatabaseHas('logs_actividad', [
            'id' => $logs_id,
            'nivel' => 'info',
            'accion' => 'cliente.creado',
            'descripcion' => 'Se ha creado un nuevo cliente con ID: ' . $logs_id,
            'entidad_tipo' => 'App\Models\Cliente',
            'entidad_id' => $logs_id,
            'metodo_http' => 'POST',
            'ruta_url' => '/api/cliente',
            'codigo_estado' => 201,
            'direccion_ip' => '127.0.0.1',
            'agente_usuario' => 'Symfony',
            'metadatos' => json_encode($payload),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_rechaza_solicitud_datos_faltantes_correo_invalido():void 
    {
        $payload_invalido = [
            'nombre_cliente' => '', 
            'correo_cliente' => 'correo_invalido',
            'mensaje' => '',
        ];

        $response = $this->postJson('/api/cliente', $payload_invalido);
        $response->assertStatus(422)
                    ->assertJsonValidationErrors(['nombre_cliente', 'correo_cliente','mensaje',]);
    }

    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
