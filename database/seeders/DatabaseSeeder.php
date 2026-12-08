<?php

namespace Database\Seeders;

use App\Models\Estatus;
use App\Models\Modulos;
use App\Models\User;
use App\Models\tipo_documento;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            tipo_documento_seeder::class,
            modulos_seeder::class,
            estatus_seeder::class,
        ]);
    }
}
