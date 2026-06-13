<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Para MySQL, necesitamos cambiar el enum dropando y recreando la columna
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('department');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('department', [
                'ventas',
                'soporte',
                'consumibles',
                'administracion'
            ])->nullable()->after('email');
        });
    }

    public function down(): void
    {
        // Revertir a los departamentos anteriores
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('department');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('department', [
                'ventas',
                'servicio_tecnico',
                'garantias',
                'refacciones',
                'administracion'
            ])->nullable()->after('email');
        });
    }
};
