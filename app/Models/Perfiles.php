<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use App\Models\Estatus;
use App\Models\logs_Actividad;


class Perfiles extends Model implements JWTSubject
{
    //
    use Notifiable, HasFactory;
    protected $table = 'perfiles';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nombres',
        'apellidos',
        'titular',
        'ubicacion',
        'telefono',
        'url_foto',
        'estatus_id',
        'url_curriculum',
        'correo',
    ];

    /**
     * Create a new perfil instance.
     */

    public function creacion_perfil(array $data)
    {   
        try {

            DB::beginTransaction();

            $nuevoPerfil = self::create([
                'nombres' => $data['nombres'],
                'apellidos' => $data['apellidos'],
                'titular' => $data['titular'],
                'ubicacion' => $data['ubicacion'] ?? null,
                'telefono' => $data['telefono'] ?? null,
                'url_foto' => $data['url_foto'] ?? null,
                'estatus_id' => $data['estatus_id'],
                'url_curriculum' => $data['url_curriculum'] ?? null,
                'correo' => $data['correo'],
            ]);

            $log_exitoso = logs_Actividad::crear_log([
                'nivel' => 'info',
                'accion' => 'perfil.creado',
                'descripcion' => 'Se ha creado un nuevo perfil con ID: ' . $nuevoPerfil->id,
                'entidad_tipo' => self::class,
                'entidad_id' => $nuevoPerfil->id,
                'metodo_http' => 'POST',
                'ruta_url' => null,
                'codigo_estado' => 201,
                'direccion_ip' => server('REMOTE_ADDR') ?? null,
                'agente_usuario' => server('HTTP_USER_AGENT') ?? null,
                'metadatos' => json_encode(['perfil_id' => $nuevoPerfil->id]),
            ]);

            DB::commit();

            return $nuevoPerfil;

        } catch (\Exception $e) {

            Log::error('Error al crear el perfil: ' . $e->getMessage());
            throw new \Exception('Error al crear el perfil.');

        } catch (QueryException $qe) {

            Log::error('Error de consulta al crear el perfil: ' . $qe->getMessage());
            throw new \Exception('Error de base de datos al crear el perfil.');
        }
    }

    /**
     * Get the estatus associated with the perfil.
     */

    public function estatus()
    {
        return $this->belongsTo(Estatus::class, 'estatus_id', 'id');
    }

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}
