<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = [
        'nombre',
        'precio',
        'descripcion',
        'imagen_url',
        'presentacion_id',
        'tipo_de_producto_id',
        'categoria_id',
        'disponible',
        'cantidad'
    ];

    public function categoria(){
        return $this->belongsTo(Categoria::class);
    }

    public function presentacion(){
        return $this->belongsTo(Presentacion::class);
    }

    public function tipo_de_producto(){
        return $this->belongsTo(TipoDeProducto::class);
    }


    public function detalles(){
        return $this->hasMany(DetallePedido::class);
    }

}
