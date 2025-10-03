<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // <- Esta línea es la corrección
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;


    /**
     * Los atributos que se pueden asignar masivamente al modelo User.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', 
    ];


    /**
     * Los atributos que deben ocultarse al serializar el modelo User.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];


    /**
     * Los atributos que deben ser convertidos a tipos nativos.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Asigna el rol 'Student' por defecto al crear un nuevo usuario si no se especifica.
     * Se ejecuta automáticamente al crear el modelo User.
     *
     * @return void
     */
    protected static function booted()
    {
        static::creating(function (User $user) {
            // Si el rol no está definido, asigna 'Student' por defecto
            if (is_null($user->role)) {
                $user->role = 'Student';
            }
        });
    }
}
