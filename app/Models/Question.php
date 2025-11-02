<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo Question
 *
 * Representa una pregunta perteneciente a una encuesta.
 * Cada pregunta puede tener múltiples respuestas de diferentes usuarios.
 */
class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'survey_id',
        'text',
        'type',
    ];

    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }
}
