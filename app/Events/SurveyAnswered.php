<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Evento que se dispara cada vez que un usuario responde una encuesta.
 *
 * Se utiliza para registrar o ejecutar acciones automáticas (por ejemplo,
 * enviar notificaciones o escribir en el log del sistema).
 */

class SurveyAnswered
{

    use Dispatchable, SerializesModels;

    public $user_id;
    public $survey_id;
    public $timestamp;


    /**
     * Create a new event instance.
     */
    public function __construct($user_id, $survey_id)
    {
        $this->user_id = $user_id;
        $this->survey_id = $survey_id;
        $this->timestamp = now();
    }
}
