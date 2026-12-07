<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class portafolioEsAlexTest extends TestCase
{
    /**
     * A basic feature test example.
     */

    use RefreshDatabase; 

    protected int $estatus_id;

    protected function setUp(): void
    {
        parent::setUp();

        $this->estatus_id = DB::table('estatus')->insertGetId([
            'nombre' => 'Activo',
            'descripcion' => 'Estatus activo para proyectos',
            'color' => '#00FF00',
            'modulo_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_puede_listar_proyectos_tecnologias(): void 
    {
        $tecnologia_id = DB::table('tecnologias')->insertGetId([
            'nombre' => 'Laravel',
            'categoria' => 'Framework',
            'icono_slug' => 'laravel-icon',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $proyecto_destacado_id = (string) Str::uuid();
        DB::table('proyectos')->insert([
            'id' => $proyecto_destacado_id,
            'titulo' => 'Proyecto Destacado',
            'slug' => 'proyecto-destacado',
            'descripcion_corta' => 'Descripción corta del proyecto destacado',
            'problema_resuelto' => 'Problema resuelto por el proyecto destacado',
            'detalles_arquitectura' => 'Detalles de arquitectura del proyecto destacado',
            'metricas_clave' => 'Métricas clave del proyecto destacado',
            'url_repositorio' => 'https://github.com/laravel/laravel',
            'url_demo' => 'https://laravel.com',
            'url_documentacion_api' => 'https://laravel.com/docs',
            'es_destacado' => true,
            'estatus_id' => $this->estatus_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('r_proyecto_tecnologia')->insert([
            'proyecto_id' => $proyecto_destacado_id,
            'tecnologia_id' => $tecnologia_id,
        ]);

        DB::table('proyectos')->insert([
            'id' => (string) Str::uuid(),
            'titulo' => 'Proyecto No Destacado',
            'slug' => 'proyecto-no-destacado',
            'descripcion_corta' => 'Descripción corta del proyecto no destacado',
            'problema_resuelto' => 'Problema resuelto por el proyecto no destacado',
            'detalles_arquitectura' => 'Detalles de arquitectura del proyecto no destacado',
            'metricas_clave' => 'Métricas clave del proyecto no destacado',
            'url_repositorio' => 'https://github.com/laravel/laravel',
            'url_demo' => 'https://laravel.com',
            'url_documentacion_api' => 'https://laravel.com/docs',
            'es_destacado' => false,
            'estatus_id' => $this->estatus_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->getJson('/api/proyectos?destacados=1');
        $response->assertStatus(200)
                    ->assertJsonFragment(['titulo' => 'Proyecto Destacado'])
                    ->assertJsonMissing(['titulo' => 'Proyecto No Destacado']);
    }

    public function test_lista_proyecto_detallado_por_slug(): void 
    {
        DB::table('proyectos')->insert([
            'id' => (string) Str::uuid(),
            'titulo' => 'Proyecto Detallado',
            'slug' => 'proyecto-detallado',
            'descripcion_corta' => 'Descripción corta del proyecto detallado',
            'problema_resuelto' => 'Detallar el proyecto destacado',
            'metricas_clave' => 'Test para una arquitectura limpia',
            'estatus_id' => $this->estatus_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->getJson('/api/proyectos/proyecto-detallado');
        $response->assertStatus(200)
                    ->assertJsonPath('data.slug', 'proyecto-detallado')
                    ->assertJsonPath('data.metricas_clave', 'Test para una arquitectura limpia');
    }

    public function test_retorna_404_si_slug_no_existe(): void 
    {
        $response = $this->getJson('/api/proyectos/proyecto-no-existe');

        $response->assertStatus(404);
    }

    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
