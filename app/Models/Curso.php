<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $fillable = [
        'docente_id',
        'nombre',
        'ciclo',
        'creditos',
        'imagen'
    ];

    public function docente()
    {
        return $this->belongsTo(Docente::class);
    }
}