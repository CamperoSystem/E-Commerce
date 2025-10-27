<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subtotal',
        'impuestos',
        'total',
        'estado',
        'metodo',
        'estatus',
        'direccion_envio',
        'ciudad_envio',
        'estado_envio',
        'codigo_postal_envio',
        'pais_envio',
        'numero_tracking',
        'servicio_envio',
        'fecha_envio',
        'fecha_entrega_estimada',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'pedido_producto')
                    ->withPivot('cantidad', 'precio_unitario')
                    ->withTimestamps();
    }
}
