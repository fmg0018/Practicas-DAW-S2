<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{

    /**
     * Muestra el formulario de edición de perfil del usuario autenticado.
     *
     * @param Request $request Solicitud HTTP con el usuario autenticado
     * @return \Illuminate\View\View Vista de edición de perfil
     */
    public function edit(Request $request): View
    {
        // Retorna la vista 'profile.edit' con los datos del usuario actual
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }


    /**
     * Actualiza la información del perfil del usuario.
     * Si el email cambia, lo marca como no verificado.
     *
     * @param ProfileUpdateRequest $request Solicitud con datos validados
     * @return \Illuminate\Http\RedirectResponse Redirección con estado
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // Actualiza los datos del usuario
        $request->user()->fill($request->validated());

        // Si el email fue modificado, se marca como no verificado
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        // Redirige a la edición de perfil con mensaje de éxito
        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }


    /**
     * Elimina la cuenta del usuario autenticado tras validar la contraseña.
     * Cierra sesión, invalida la sesión y redirige a la raíz.
     *
     * @param Request $request Solicitud HTTP con validación de contraseña
     * @return \Illuminate\Http\RedirectResponse Redirección a la raíz
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Valida la contraseña antes de eliminar la cuenta
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Cierra sesión y elimina el usuario
        Auth::logout();
        $user->delete();

        // Invalida la sesión y regenera el token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirige a la página principal
        return Redirect::to('/');
    }
}
