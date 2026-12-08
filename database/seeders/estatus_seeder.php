<?php

namespace Database\Seeders;

use App\Models\Estatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class estatus_seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $nombre_estatus = ['Activo', 'Inactivo', 'Suspendido'];
        $descripcion_estatus = ['Recurso activo', 'Recurso Inactivo', 'Recurso Suspendido del sistema'];
        $color_estatus = ['198754', 'ffc107', '6c757d'];
        $modulo_id = 1;

        foreach($nombre_estatus as $index => $module) {
            Estatus::create([
                'nombre' => $module,
                'descripcion' => $descripcion_estatus[$index],
                'color' => $color_estatus[$index],
                'modulo_id' => $modulo_id
            ]);
        }

    }
}
