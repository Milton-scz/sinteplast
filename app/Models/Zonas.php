<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Zonas extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
        'user_id',
    ];
    public function supervisor()
    {
        return $this->belongsTo(User::class);
    }
    public function ruta()
    {
        return $this->hasMany(Rutas::class);
    }
}
