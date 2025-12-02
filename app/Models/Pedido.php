<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    //
    protected $fillable = ['user_id', 'total', 'pedido_estado_id', 'pago_estado_id', 'pago_metodo_id', 'qr_base64', 'nombre_cliente'];

    public function detalles()
    {
        return $this->hasMany(DetallePedido::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function pagoMetodo()
    {
        return $this->belongsTo(PagoMetodo::class);
    }

    public function pagoEstado()
    {
        return $this->belongsTo(PagoEstado::class);
    }

    public function pedidoEstado()
    {
        return $this->belongsTo(PedidoEstado::class);
    }
}
