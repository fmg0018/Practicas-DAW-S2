<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{

    /**
     * Muestra la vista de inicio de sesión.
     *
     * @return \Illuminate\View\View Vista de login
     */
    public function create(): View
    {
        // Retorna la vista 'auth.login' para que el usuario pueda autenticarse.
        return view('auth.login');
    }


    /**
     * Procesa la solicitud de autenticación del usuario.
     *
     * @param LoginRequest $request Solicitud con credenciales de login
     * @return \Illuminate\Http\RedirectResponse Redirección al dashboard
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Autentica al usuario y regenera la sesión
        $request->authenticate();
        $request->session()->regenerate();
        // Redirige al dashboard
        return redirect()->intended(route('dashboard', absolute: false));
    }


    /**
     * Cierra la sesión autenticada del usuario.
     *
     * @param Request $request Solicitud HTTP
     * @return \Illuminate\Http\RedirectResponse Redirección a la raíz
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Cierra la sesión y limpia los datos
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        // Redirige a la página principal
        return redirect('/');
    }
}
