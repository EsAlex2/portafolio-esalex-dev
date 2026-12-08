<?php

namespace App\Http\Controllers;

use App\Http\Request\create_resourse;
use App\Models\Perfiles;
use App\Models\Estatus;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException; 
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use PDOException;

class perfil_controller extends Controller
{
    //
    public function crear_perfil(create_resourse $request)
    {
        try {
            $cedula_perfil = Perfiles::obtener_perfil_por_cedula($request->input('perfil.numero_documento'));

            if($this->resultado_vacio($cedula_perfil)){
                
                return $this->errors('No se encontro el perfil para el portafolio', 404); 
            }

        } catch (PDOException $e) {

        }
    }

    public function resultado_vacio(mixed $resultado): bool
    {
        if($resultado instanceof Collection){
            return $resultado->isEmpty();
        }

        return empty($resultado);
    }
}
