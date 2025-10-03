<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Actualiza la contraseña del usuario autenticado.
     *
     * Valida la contraseña actual y la nueva, luego la actualiza en la base de datos.
     *
     * @param Request $request Solicitud HTTP con datos de la contraseña
     * @return \Illuminate\Http\RedirectResponse Redirección con estado
     */
    public function update(Request $request): RedirectResponse
    {
        // Valida la contraseña actual y la nueva
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        // Actualiza la contraseña en la base de datos
        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        // Redirige con mensaje de éxito
        return back()->with('status', 'password-updated');
    }
}
