<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Estatus extends Model
{
    //
    use Notifiable, HasFactory;

    protected $table = 'estatus';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nombre',
        'descripcion',
        'color',
        'modulo_id',
    ];

    /**
     * Get the modulo associated with the estatus.
     */
    public function modulo()
    {
        return $this->belongsTo(Modulos::class, 'modulo_id', 'id');
    }
}
