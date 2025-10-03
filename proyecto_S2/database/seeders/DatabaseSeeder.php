<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema; // Importación necesaria para Schema


/**
 * Seeder principal para poblar la base de datos con roles, permisos y usuarios de prueba.
 *
 * Limpia las tablas principales, crea roles y permisos, y genera usuarios de ejemplo.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Ejecuta el seeder principal de la aplicación.
     *
     * - Limpia las tablas de roles, permisos y usuarios.
     * - Crea roles y permisos básicos.
     * - Asigna permisos a roles.
     * - Crea usuarios de prueba y les asigna roles.
     *
     * @return void
     */
    public function run(): void
    {
        // Desactiva restricciones de clave foránea para limpiar tablas
        Schema::disableForeignKeyConstraints();

        // Limpieza de datos de desarrollo
        DB::table('model_has_roles')->truncate();
        DB::table('users')->truncate();
        DB::table('roles')->truncate();
        DB::table('permissions')->truncate();
        DB::table('role_has_permissions')->truncate();

        // Activa restricciones de clave foránea
        Schema::enableForeignKeyConstraints();

        // Crear roles
        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $studentRole = Role::firstOrCreate(['name' => 'student']);

        // Crear permisos
        $permissions = [
            'manage-users',
            'create-courses',
            'edit-courses',
        ];
        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName]);
        }

        // Asignar permisos a roles
        $superAdminRole->givePermissionTo(Permission::all());
        $adminRole->givePermissionTo(['create-courses', 'edit-courses']);

        // Crear usuarios de prueba y asignar roles
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@app.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $superAdmin->assignRole($superAdminRole);

        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@app.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole($adminRole);

        $student = User::create([
            'name' => 'Student Test',
            'email' => 'student@app.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $student->assignRole($studentRole);
    }
}
