<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


/**
 * Migración para crear las tablas 'cache' y 'cache_locks'.
 *
 * Permiten almacenar datos en caché y gestionar bloqueos de caché.
 */
return new class extends Migration
{
    /**
     * Ejecuta la migración para crear las tablas de caché.
     *
     * @return void
     */
    public function up(): void
    {
        // Tabla principal de caché
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        // Tabla para bloqueos de caché
        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });
    }

    /**
     * Revierte la migración eliminando las tablas de caché.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};
