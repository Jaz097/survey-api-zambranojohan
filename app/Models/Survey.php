<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Survey
 *
 * Representa una encuesta creada por un usuario.
 * Cada encuesta puede tener múltiples preguntas y respuestas asociadas.
 * Incluye un scope global que filtra automáticamente solo las encuestas activas.
 */

class Survey extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'status',
        'created_by',
    ];

    protected static function booted()
    {
        static::addGlobalScope('active', function ($query) {
            $query->where('status', 'active');
        });
    }

    /**
     * Relación: una encuesta pertenece a un usuario
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relación: una encuesta tiene muchas preguntas
     */
    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}
