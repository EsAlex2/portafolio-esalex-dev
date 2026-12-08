<?php

namespace Database\Seeders;

use App\Models\Modulos;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class modulos_seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $nombre = ['General', 'Test'];
        $descripcion = ['Aspectos Generales del sistema', 'Modulo de pruebas'];

        foreach($nombre as $index => $module) {
            Modulos::create([
                'nombre' => $module,
                'descripcion' => $descripcion[$index],
            ]);
        }
    }
}
