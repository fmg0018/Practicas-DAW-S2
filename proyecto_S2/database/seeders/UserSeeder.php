<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User; 
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash; 


/**
 * Seeder para crear usuarios, roles y permisos básicos en la base de datos.
 *
 * Crea los permisos de usuario y libro, los roles 'super-admin' y 'student',
 * y asigna los permisos correspondientes a cada rol. Además, crea dos usuarios de ejemplo.
 */
class UserSeeder extends Seeder
{
    /**
     * Ejecuta el seeder para poblar la base de datos con usuarios, roles y permisos.
     *
     * - Crea permisos de usuario y libro.
     * - Crea roles 'super-admin' y 'student'.
     * - Asigna todos los permisos al super-admin y permisos limitados al student.
     * - Crea usuarios de ejemplo y les asigna el rol correspondiente.
     *
     * @return void
     */
    public function run(): void
    { 
        // Crear permisos de usuario
        Permission::firstOrCreate(['name' => 'ver usuarios', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'crear usuarios', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'editar usuarios', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'eliminar usuarios', 'guard_name' => 'web']);

        // Crear permisos de libro
        Permission::firstOrCreate(['name' => 'ver libros', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'crear libros', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'editar libros', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'eliminar libros', 'guard_name' => 'web']);

        // Crear rol super-admin y asignar todos los permisos
        $roleAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $permissionsAdmin = Permission::query()->pluck('name');
        $roleAdmin->syncPermissions($permissionsAdmin);

        // Crear usuario admin y asignar rol
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@example.com'], 
            [
                'name' => 'Admin',
                'password' => Hash::make('12345'), 
                'email_verified_at' => now(),
            ]
        );
        $adminUser->assignRole($roleAdmin);

        // Crear rol student y asignar permisos limitados
        $roleStudent = Role::firstOrCreate(['name' => 'student']);
        $roleStudent->syncPermissions(['ver libros']);

        // Crear usuario student y asignar rol
        $studentUser = User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User',
                'password' => Hash::make('2345'), 
                'email_verified_at' => now(),
            ]
        );
        $studentUser->assignRole($roleStudent);
    }
}