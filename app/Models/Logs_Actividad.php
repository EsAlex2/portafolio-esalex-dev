<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;

class Logs_Actividad extends Model
{
    //
    use Notifiable;
    protected $table = 'logs_actividad';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nivel',
        'accion',
        'descripcion',
        'entidad_tipo',
        'entidad_id',
        'metodo_http',
        'ruta_url',
        'codigo_estado',
        'direccion_ip',
        'agente_usuario',
        'metadatos'
    ];

    /**
     * Create a new log entry.
     */
    public function crear_log(array $data)
    {
        try {
            $nuevoLog = self::create([
                'nivel' => $data['nivel'],
                'accion' => $data['accion'],
                'descripcion' => $data['descripcion'],
                'entidad_tipo' => $data['entidad_tipo'] ?? null,
                'entidad_id' => $data['entidad_id'] ?? null,
                'metodo_http' => $data['metodo_http'] ?? null,
                'ruta_url' => $data['ruta_url'] ?? null,
                'codigo_estado' => $data['codigo_estado'] ?? null,
                'direccion_ip' => $data['direccion_ip'] ?? null,
                'agente_usuario' => $data['agente_usuario'] ?? null,
                'metadatos' => $data['metadatos'] ?? null,
            ]);

            return $nuevoLog;

        } catch (\Exception $e) {

            Log::error('Error al crear el log de actividad: ' . $e->getMessage());
            throw new \Exception('Error al crear el log de actividad.');

        } catch (QueryException $qe) {
            
            Log::error('Error de consulta al crear el log de actividad: ' . $qe->getMessage());
            throw new \Exception('Error de base de datos al crear el log de actividad.');

        }
    }
}
