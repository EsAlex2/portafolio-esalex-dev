<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use App\Models\Estatus;

class Perfiles extends Model implements JWTSubject
{
    //
    use Notifiable;
    protected $table = 'perfiles';
    protected $primaryKey = 'id';
    protected $fillable = [
        'tipo_documento_id',
        'numero_documento',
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

    public function tipo_documento()
    {
        return $this->belongsTo(tipo_documento::class, 'tipo_documento_id', 'id');
    }


    public static function obtener_perfil_por_cedula(string $numero_documento)
    {
        return self::where('numero_documento', $numero_documento)->first();
    }

    /**
     * Create a new perfil instance.
     */

    public static function creacion_perfil(array $data)
    {
        try {

            $nuevoPerfil = self::create([
                'tipo_documento_id' => $data['tipo_documento_id'],
                'numero_documento' => $data['numero_documento'],
                'nombres' => $data['nombres'],
                'apellidos' => $data['apellidos'],
                'titular' => $data['titular'],  // Desarrollador Backend, Desarrollador Fronend, Desarrollador FullStack
                'ubicacion' => $data['ubicacion'] ?? null,
                'telefono' => $data['telefono'] ?? null,
                'url_foto' => $data['url_foto'] ?? null,
                'estatus_id' => $data['estatus_id'],
                'url_curriculum' => $data['url_curriculum'] ?? null,
                'correo' => $data['correo'],
            ]);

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
