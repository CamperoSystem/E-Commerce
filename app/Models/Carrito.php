<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrito extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subtotal',
        'impuesto',
        'total',
        'estado', // 👈 importante para manejar si el carrito está activo o pagado
    ];

    /**
     * 🔹 Relación con el usuario
     */
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * 🔹 Relación con los ítems del carrito
     */
    public function items()
    {
        return $this->hasMany(CarritoItem::class);
    }

    /**
     * 🔹 Recalcular totales (subtotal, impuesto y total)
     */
    public function actualizarTotales()
    {
        $subtotal = $this->items->sum('subtotal');
        $this->subtotal = $subtotal;
        $this->impuesto = $subtotal * 0.13; // 13% de impuesto
        $this->total = $subtotal + $this->impuesto;
        $this->save();
    }
}
