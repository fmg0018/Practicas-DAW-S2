<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


/**
 * Seeder para crear y asignar permisos a los roles principales de la aplicación.
 *
 * Define y crea los permisos, luego los asigna a los roles 'student', 'admin' y 'super-admin'.
 */
class PermissionSeeder extends Seeder
{
    /**
     * Ejecuta el seeder para poblar la base de datos con permisos y asignarlos a roles.
     *
     * - Limpia la caché de permisos.
     * - Crea los permisos definidos.
     * - Asigna permisos a los roles según la lógica de negocio.
     *
     * @return void
     */
    public function run(): void
    {
        // Limpiar caché de permisos (crucial para Spatie)
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Definir los permisos que existirán en la base de datos
        $permissions = [
            'view-dashboard',
            'manage-users',
            'edit-settings',
            'create-posts',
            'edit-own-posts',
            'delete-posts',
            'enroll-courses', // Permiso específico de Student
            'manage-roles',   // Permiso específico de Super-Admin
        ];

        // Crear los permisos si no existen
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        // Buscar los roles
        $superAdminRole = Role::where('name', 'super-admin')->first();
        $adminRole = Role::where('name', 'admin')->first();
        $studentRole = Role::where('name', 'student')->first();

        // Asignar permisos a Student (limitados)
        if ($studentRole) {
            $studentRole->givePermissionTo([
                'view-dashboard',
                'enroll-courses',
                'edit-own-posts'
            ]);
        }

        // Asignar permisos a Admin (gestión, menos el más sensible)
        if ($adminRole) {
            $adminRole->givePermissionTo(Permission::all()); // O una lista específica
            $adminRole->revokePermissionTo('manage-roles'); // Revocamos el más sensible
        }

        // Asignar todos los permisos a Super-Admin
        if ($superAdminRole) {
            $superAdminRole->givePermissionTo(Permission::all());
            $superAdminRole->givePermissionTo('manage-roles');
        }
    }
}

