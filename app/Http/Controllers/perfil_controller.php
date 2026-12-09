<?php

namespace App\Http\Controllers;

use App\Http\Requests\create_resourse;
use App\Http\Requests\GetRequest;
use App\Traits\ApiResponse;
use App\Models\Perfiles;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Throwable;

class perfil_controller extends Controller
{
    //
    use ApiResponse;

    public function obtener_perfil(GetRequest $request)
    {
        try {
            $tipo_doc = $this->tipo_documento_map($request->tipo_documento_id);
            $td = $tipo_doc['tipo_documento_id'];

            $cedula_limpia = trim($request->numero_documento);
            $perfil = Perfiles::obtener_perfil_tipo_doc($td, $cedula_limpia);

            if ($this->resultado_vacio($perfil)) {
                return $this->error_response('No se encontro el perfil asociado a este numero de documento', 404);
            }

            return $perfil;

        } catch (QueryException $e) {
            Log::error('Error de BD en obtener_perfil', [
                'numero_documento' => $request->numero_documento,
                'message' => $e->getMessage(),
            ]);

            return $this->error_internal_response('Error inesperado de BD en nuestro servicio', 500);
        } catch (Throwable $e) {
            Log::error('Error inesperado en obtener_perfil', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return $this->error_internal_response('Error inesperado en nuestro servicio', 500);
        }
    }

    public function crear_perfil(create_resourse $request)
    {
        try {
            $cedula_limpia = trim($request->input('perfil.numero_documento'));
            $perfil = Perfiles::obtener_perfil_por_cedula($cedula_limpia);


            if ($perfil) {

                return $this->error_server('Ya existen un perfil asociado a este numero de documento!', 409);

            } else if ($this->resultado_vacio($perfil)) {

                return $this->errors('No se encontro el perfil para el portafolio', 404);
            }

            $Tipo_Documento = $this->tipo_documento_map($request->input('perfil.tipo_documento_id'));

            $data = [
                'tipo_documento_id' => $Tipo_Documento['tipo_documento_id'],
                'numero_documento' => $cedula_limpia,
                'nombres' => strtoupper(trim((string) $request->input('perfil.nombres'))),
                'apellidos' => strtoupper(trim((string) $request->input('perfil.apellidos'))),
                'titular' => strtoupper(trim((string) $request->input('perfil.titular'))),
                'ubicacion' => strtoupper(trim((string) $request->input('perfil.ubicacion'))),
                'telefono' => strtoupper(trim((string) $request->input('perfil.telefono'))),
                'estatus_id' => 1,
                'correo' => strtoupper(trim((string) $request->input('perfil.correo'))),
            ];

            $perfil_nuevo = Perfiles::creacion_perfil($data);

            return $this->successResponse($perfil_nuevo, 201, 'Perfil creado Exitosamente!');

        } catch (QueryException $e) {
            Log::error('Error de BD en crear_perfil', [
                'numero_documento' => $request->input('perfil.numero_documento'),
                'message' => $e->getMessage(),
            ]);

            return $this->error_internal_response('Error inesperado de BD en nuestro servicio', 500);

        } catch (Throwable $e) {
            Log::error('Error inesperado en crear_perfil', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return $this->error_internal_response('Error inesperado en nuestro servicio', 500);
        }
    }

    public function actualizar_perfil(GetRequest $request, string $numero_documento){
        try {
            //eliminamos espacios innecesarios en la cedula de identidad
            $cedula_limpia = trim($numero_documento);

            //antes de actualizar el perfil, hacemos la busqueda del mismo
            $perfil = Perfiles::obtener_perfil_por_cedula($cedula_limpia);

            //validamos que la busqueda del usuario exista, si viene vacio, no existe y retorna un mensaje con 404
            if($this->resultado_vacio($perfil)){
                return $this->error_response('No se encontro un perfil asociado a este numero de cedula!', 404);
            }



        } catch (QueryException $e) {

        }
    }

    public function resultado_vacio(mixed $resultado): bool
    {
        if ($resultado instanceof Collection) {
            return $resultado->isEmpty();
        }

        return empty($resultado);
    }

    public function tipo_documento_map(string|int|null $tipo_documento)
    {

        $mapeo_tipo_documento = ['V' => 1, 'J' => 2, 'FV' => 3];

        $tipo_documento_recibido = strtoupper(trim((string) ($tipo_documento ?? '')));
        $tipo_documento_numerico = is_numeric($tipo_documento_recibido)
            ? (int) $tipo_documento_recibido
            : ($mapeo_tipo_documento[$tipo_documento_recibido] ?? null);

        $mapeo_inverso = array_flip($mapeo_tipo_documento);
        $tipo_documento_string = $mapeo_inverso[$tipo_documento_numerico] ?? 'V';

        return [
            'tipo_documento_id' => $tipo_documento_numerico,
            'tipoDocumento' => $tipo_documento_string,
        ];
    }
}

