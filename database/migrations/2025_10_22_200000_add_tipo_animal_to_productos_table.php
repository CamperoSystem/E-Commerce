<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('productos', 'tipo_animal')) {
            Schema::table('productos', function (Blueprint $table) {
                // Hacemos nullable para evitar problemas con datos existentes
                $table->string('tipo_animal')->nullable()->after('precio');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('productos', 'tipo_animal')) {
            Schema::table('productos', function (Blueprint $table) {
                // Nota: en SQLite esto puede fallar; en ese caso la reversión manual es necesaria
                $table->dropColumn('tipo_animal');
            });
        }
    }
};
