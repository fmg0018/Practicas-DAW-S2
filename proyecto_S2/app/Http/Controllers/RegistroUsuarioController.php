<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log; // ¡Importante para los logs!

// Clase base Controller no se importa aquí, se extiende la clase base de Laravel
class RegistroUsuarioController extends \Illuminate\Routing\Controller
{

    /**
     * Muestra la vista del formulario de registro de usuario.
     *
     * @return \Illuminate\View\View Vista del formulario de registro
     */
    public function showRegistrationForm()
    {
        // Retorna la vista 'register' para que el usuario pueda registrarse.
        return view('register'); 
    }

    /**
     * Procesa la solicitud de registro de un nuevo usuario.
     *
     * 1. Valida los datos recibidos del formulario.
     * 2. Crea el usuario con la contraseña hasheada.
     * 3. Asigna el rol 'student' al usuario recién creado.
     * 4. Inicia sesión y redirige al dashboard.
     * 5. Loguea los eventos importantes y errores.
     *
     * @param Request $request Datos del formulario de registro
     * @return \Illuminate\Http\RedirectResponse Redirección al dashboard o errores
     */
    public function registerUser(Request $request)
    {
        // Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if ($validator->fails()) {
            // Si la validación falla, se loguea y se retorna con errores
            Log::info('FALLO DE VALIDACION en el registro. Errores: ' . $validator->errors()->toJson());
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Validación exitosa, se intenta crear el usuario
        Log::info('VALIDACION EXITOSA. Intentando crear usuario con email: ' . $request->email);

        try {
            // Crear el nuevo usuario
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            Log::info('USUARIO CREADO y listo para asignacion de rol. ID: ' . $user->id);

            // Asignar el rol 'student' por defecto
            $user->assignRole('student');
            Log::info('ROL ASIGNADO: student al usuario ID: ' . $user->id);

            // Iniciar sesión con el usuario recién creado (Autenticación)
            Auth::login($user);

            // Redireccionar al dashboard
            return redirect()->route('dashboard');

        } catch (\Exception $e) {
            // Loguea el error crítico y retorna con mensaje de error
            Log::error('ERROR CRITICO en la creacion/asignacion de rol: ' . $e->getMessage());
            return redirect()->back()->withErrors(['general' => 'Ocurrió un error al procesar tu solicitud.']);
        }
    }
}
