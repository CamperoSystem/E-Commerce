<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('usuarios', function (Blueprint $table) {
            if (!Schema::hasColumn('usuarios', 'direccion')) {
                $table->string('direccion')->nullable()->after('telefono');
            }
            if (!Schema::hasColumn('usuarios', 'ciudad')) {
                $table->string('ciudad')->nullable()->after('direccion');
            }
            if (!Schema::hasColumn('usuarios', 'codigo_postal')) {
                $table->string('codigo_postal')->nullable()->after('ciudad');
            }
            if (!Schema::hasColumn('usuarios', 'pais')) {
                $table->string('pais')->default('España')->after('codigo_postal');
            }
            if (!Schema::hasColumn('usuarios', 'avatar')) {
                $table->string('avatar')->nullable()->after('pais');
            }
            if (!Schema::hasColumn('usuarios', 'ultimo_login')) {
                $table->timestamp('ultimo_login')->nullable()->after('remember_token');
            }
        });
    }

    public function down()
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropColumn([
                'direccion',
                'ciudad',
                'codigo_postal',
                'pais',
                'avatar',
                'ultimo_login'
            ]);
        });
    }
};