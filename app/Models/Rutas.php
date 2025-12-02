<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rutas extends Model
{
    protected $fillable = [
        'nombre',
        'dias',
        'estado',
        'zona_id',
        'user_id',
    ];
    public function vendedor()
    {
        return $this->belongsTo(User::class);
    }
    public function zona()
    {
        return $this->belongsTo(Zonas::class);
    }
}
