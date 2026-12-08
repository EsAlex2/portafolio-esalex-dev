<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tipo_documento extends Model
{
    //
    protected $table = 'public.tipo_documentos';
    protected $primary_key = 'id';
    protected $fillable = ['descripcion', 'valor'];

    public function perfiles()
    {
        return $this->hasMany(Perfiles::class, 'tipo_documento_id', 'id');
    }
}
