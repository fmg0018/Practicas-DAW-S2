<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


/**
 * Migración para agregar la columna 'role' a la tabla 'users'.
 *
 * Permite asignar roles a los usuarios directamente en la base de datos.
 */
return new class extends Migration
{
    /**
     * Ejecuta la migración para agregar la columna 'role'.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Añade la columna 'role' como string, puede ser nula y se coloca después de 'email'.
            $table->string('role')->after('email')->nullable();
        });
    }

    /**
     * Revierte la migración eliminando la columna 'role'.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
