<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Envía una nueva notificación de verificación de email al usuario.
     *
     * Si el email ya está verificado, redirige al dashboard. Si no, envía el correo de verificación.
     *
     * @param Request $request Solicitud HTTP
     * @return \Illuminate\Http\RedirectResponse Redirección con estado
     */
    public function store(Request $request): RedirectResponse
    {
        // Si el email ya está verificado, redirige al dashboard
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        // Envía el correo de verificación
        $request->user()->sendEmailVerificationNotification();

        // Redirige con mensaje de éxito
        return back()->with('status', 'verification-link-sent');
    }
}
