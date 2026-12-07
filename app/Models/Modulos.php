<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Modulos extends Model
{
    //
    use Notifiable, HasFactory;

    protected $table = 'modulos';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    /**
     * Get the estatus associated with the modulo.
     */
    public function estatus()
    {
        return $this->hasMany(Estatus::class, 'modulo_id', 'id');
    }
}
