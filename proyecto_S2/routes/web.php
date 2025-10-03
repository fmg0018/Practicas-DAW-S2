<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\User; 


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Este archivo define las rutas principales de la aplicación web.
| Incluye rutas públicas, protegidas por autenticación y por roles.
*/

// Ruta raíz: muestra la página de bienvenida
Route::get('/', function () {
    return view('welcome');
});

// Dashboard: solo para usuarios autenticados y verificados
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Grupo de rutas para administradores (Admin/SuperAdmin)
Route::middleware(['auth', 'role:Admin|SuperAdmin'])->group(function () {
    // Panel de administración
    Route::get('/admin/panel', function () {
        // En un proyecto real, retornarías view('admin.panel');
        return "<h1>Panel de Administración (Acceso Restringido a Admin/SuperAdmin)</h1>";
    })->name('admin.panel');
});

// Grupo de rutas para estudiantes (Student)
Route::middleware(['auth', 'role:Student'])->group(function () {
    // Cursos del estudiante
    Route::get('/student/courses', function () {
        // En un proyecto real, retornarías view('student.courses');
        return "<h1>Mis Cursos (Acceso Restringido a Estudiantes)</h1>";
    })->name('student.courses');
});

// Grupo de rutas para gestión de perfil (solo autenticados)
Route::middleware('auth')->group(function () {
    // Editar perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Actualizar perfil
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Eliminar cuenta
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutas de autenticación y registro
require __DIR__.'/auth.php';