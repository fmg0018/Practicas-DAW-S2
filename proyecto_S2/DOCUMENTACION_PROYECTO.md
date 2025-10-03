# Documentación Técnica del Proyecto Laravel

## Descripción General
Este proyecto es una aplicación web desarrollada en Laravel 12.x, con PHP 8.2, SQLite como base de datos, Vite y TailwindCSS para el frontend, y Pest para testing. Implementa gestión de usuarios, roles y permisos usando Spatie Laravel Permission.

---

## Estructura Principal
- **app/Http/Controllers/**: Controladores para registro, autenticación y gestión de perfil.
- **app/Models/User.php**: Modelo de usuario, con roles y verificación de email.
- **routes/**: Rutas web, de consola y autenticación, protegidas por roles y middleware.
- **database/migrations/**: Migraciones para usuarios, roles, permisos, caché y trabajos en cola.
- **database/seeders/**: Seeders para poblar la base de datos con roles, permisos y usuarios de ejemplo.

---

## Base de Datos
- **users**: Almacena usuarios, con campos para nombre, email, contraseña, rol y verificación.
- **roles, permissions**: Tablas gestionadas por Spatie para roles y permisos.
- **Tablas pivote**: `model_has_roles`, `model_has_permissions`, `role_has_permissions` para asignaciones.
- **Otras tablas**: `sessions`, `password_reset_tokens`, `cache`, `jobs`, etc.

---

## Funcionalidad Principal
- **Registro de usuario**: Valida datos, crea usuario, asigna rol 'student', inicia sesión y redirige al dashboard.
- **Gestión de perfil**: Editar, actualizar y eliminar cuenta, con validación de contraseña.
- **Autenticación**: Login, logout, recuperación y verificación de email.
- **Roles y permisos**: Asignación automática y manual, protección de rutas por rol.
- **Seeders**: Crean roles, permisos y usuarios de prueba para desarrollo.
- **Migraciones**: Estructuran la base de datos y permiten evolución del esquema.

---

## Comandos y Flujos de Desarrollo
- **Migrar BD**: `php artisan migrate`
- **Ejecutar seeders**: `php artisan db:seed`
- **Levantar servidor**: `php artisan serve`
- **Frontend dev**: `npm run dev`
- **Ejecutar tests**: `vendor\bin\pest`

---

## Ejemplo de Rutas
- `/register`, `/login`, `/dashboard`, `/admin/panel`, `/student/courses`, `/profile`
- Rutas protegidas por middleware de autenticación y roles

---

## Archivos Clave Documentados
- **Controladores**: Cada método tiene PHPDoc y comentarios explicativos.
- **Modelos**: Propiedades y métodos documentados.
- **Seeders y migraciones**: Explican qué datos crean y cómo estructuran la base de datos.
- **Rutas**: Comentarios sobre el propósito de cada grupo y protección.

---

## Notas Adicionales
- El proyecto está preparado para ampliarse con nuevos roles, permisos y módulos.
- La documentación en el código facilita el trabajo colaborativo y el mantenimiento.

---

¿Dudas, sugerencias o necesitas ejemplos de endpoints? ¡Solicítalo!
