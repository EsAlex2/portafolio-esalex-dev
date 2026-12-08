<?php

namespace Database\Seeders;

use App\Models\tipo_documento;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class tipo_documento_seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $descripcion = ['VENEZOLANO', 'JURIDICO', 'FIRMA PERSONAL'];
        $valor = ['V', 'J', 'FV'];

        foreach($descripcion as $index => $desc) {
            tipo_documento::create([
                'descripcion' => $desc,
                'valor' => $valor[$index],
            ]);
        }
    }
}
