<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Marca el email del usuario autenticado como verificado.
     *
     * Si el email ya está verificado, redirige al dashboard. Si no, lo marca como verificado y dispara el evento.
     *
     * @param EmailVerificationRequest $request Solicitud de verificación de email
     * @return \Illuminate\Http\RedirectResponse Redirección al dashboard con estado
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        // Si el email ya está verificado, redirige al dashboard
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
        }

        // Marca el email como verificado y dispara el evento
        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        // Redirige al dashboard con parámetro de verificación
        return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
    }
}
