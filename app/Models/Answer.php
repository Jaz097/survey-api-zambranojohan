<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
/**
 * Modelo Answer
 *
 * Representa una respuesta individual que un usuario da a una pregunta
 * dentro de una encuesta. Se relaciona con el usuario, la encuesta y la pregunta.
 */
class Answer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'survey_id',
        'question_id',
        'value',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
