<?php

namespace App\Listeners;

use App\Events\SurveyAnswered;
use Illuminate\Support\Facades\Log;

/**
 * Listener que responde al evento SurveyAnswered.
 *
 * Cada vez que un usuario completa una encuesta, este listener
 * registra la acción en los logs del sistema para fines de auditoría.
 */
class SendSurveyAnsweredNotification
{
    /**
     * Create the event listener.
     */
    

    /**
     * Handle the event.
     */
    public function handle(SurveyAnswered $event): void
    {
        $mensaje = "Usuario {$event->user_id} respondio la encuesta {$event->survey_id} el {$event->timestamp}.";
        Log::info($mensaje);
    }
}
