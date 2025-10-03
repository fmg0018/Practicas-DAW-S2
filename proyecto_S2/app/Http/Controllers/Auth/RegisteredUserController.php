<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{

    /**
     * Muestra la vista de registro de usuario.
     *
     * @return \Illuminate\View\View Vista de registro
     */
    public function create(): View
    {
        // Retorna la vista 'auth.register' para que el usuario pueda registrarse.
        return view('auth.register');
    }


    /**
     * Procesa la solicitud de registro de un nuevo usuario.
     * Valida los datos, crea el usuario, dispara el evento de registro e inicia sesión.
     *
     * @param Request $request Solicitud con datos del formulario de registro
     * @return \Illuminate\Http\RedirectResponse Redirección al dashboard
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Valida los datos del formulario
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Crea el usuario
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Dispara el evento de registro
        event(new Registered($user));

        // Inicia sesión automáticamente
        Auth::login($user);

        // Redirige al dashboard
        return redirect(route('dashboard', absolute: false));
    }
}
