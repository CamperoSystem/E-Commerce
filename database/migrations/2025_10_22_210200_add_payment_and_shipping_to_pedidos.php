<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            // Información de pago
            $table->string('stripe_payment_id')->nullable();
            $table->string('payment_status')->default('pending');
            $table->string('payment_method')->nullable();
            $table->decimal('subtotal', 10, 2)->after('total');
            $table->decimal('impuesto', 10, 2)->after('subtotal');
            
            // Información de envío
            $table->string('direccion_envio')->nullable();
            $table->string('ciudad_envio')->nullable();
            $table->string('estado_envio')->nullable();
            $table->string('codigo_postal_envio')->nullable();
            $table->string('pais_envio')->default('México');
            
            // Tracking
            $table->string('numero_tracking')->nullable();
            $table->string('servicio_envio')->nullable();
            $table->timestamp('fecha_envio')->nullable();
            $table->timestamp('fecha_entrega_estimada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropColumn([
                'stripe_payment_id',
                'payment_status',
                'payment_method',
                'subtotal',
                'impuesto',
                'direccion_envio',
                'ciudad_envio',
                'estado_envio',
                'codigo_postal_envio',
                'pais_envio',
                'numero_tracking',
                'servicio_envio',
                'fecha_envio',
                'fecha_entrega_estimada'
            ]);
        });
    }
};