<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Modelo User
 *
 * Representa a un usuario del sistema.
 * Cada usuario puede crear múltiples encuestas y autenticarse
 * mediante tokens generados con Laravel Sanctum.
 */

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function surveys()
    {
        return $this->hasMany(Survey::class, 'created_by');
    }
}
