<?php

namespace App\Models;

use Laravel\Cashier\Billable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, Billable;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'email',
        'password',
        'telefono',
        'direccion',
        'ciudad',
        'codigo_postal',
        'pais',
        'avatar',
        'rol'
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'stripe_id',
        'pm_type',
        'pm_last_four'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'trial_ends_at' => 'datetime',
    ];

    /** 
     * Relación con pedidos
     */
    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class, 'user_id');
    }

    /** 
     * Relación con carritos (puede tener varios, por ejemplo, históricos)
     */
    public function carritos(): HasMany
    {
        return $this->hasMany(Carrito::class, 'user_id');
    }

    /** 
     * Retorna o crea el carrito activo del usuario
     */
    public function carritoActivo()
    {
        return $this->carritos()->whereNull('pedido_id')->firstOrCreate([
            'subtotal' => 0,
            'impuesto' => 0,
            'total' => 0,
        ]);
    }

    /** 
     * Verifica si es administrador
     */
    public function isAdmin(): bool
    {
        return $this->rol === 'admin';
    }
}
