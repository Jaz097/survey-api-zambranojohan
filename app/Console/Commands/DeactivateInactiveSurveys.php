<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Survey;
use App\Models\Answer;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

/**
 * Comando Artisan personalizado para desactivar encuestas inactivas.
 *
 * Este comando busca todas las encuestas con estado "active" y verifica si
 * han recibido respuestas en los últimos 30 días. Si no tienen actividad
 * reciente, se marcan automáticamente como "inactive".
 *
 * Autor: Johan Zambrano
 * Fecha: 2025-11-01
 */

class DeactivateInactiveSurveys extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'survey:deactivate-inactive';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Desactiva encuestas que han estado inactivas por más de 30 días.';

    /**
     * Ejecuta el comando.
     *
     * Lógica:
     * 1. Obtiene la fecha de hace 30 días.
     * 2. Recorre todas las encuestas activas.
     * 3. Verifica si tienen respuestas recientes.
     * 4. Si no hay actividad en 30 días, se desactivan.
     * 5. Registra la cantidad en el log de Laravel.
     */
    public function handle()
    {
        $hoy = Carbon::now();
        $treintaDias = $hoy->subDays(30);

        $encuetas = Survey::where('status', 'active')->get();
        $contador = 0;

        //Recorre cada encuesta y comprueba su ultima respuesta
        foreach ($encuetas as $encuesta) {
            $ultimaRespuesta = Answer::where('survey_id', $encuesta->id)
                ->orderBy('created_at', 'desc')
                ->first();

            //Si no hay respuestas o la ultima es mayor a 30 dias, desactiva la encuesta
            if (!$ultimaRespuesta || $ultimaRespuesta->created_at < $treintaDias) {
                $encuesta->update(['status' => 'inactive']);
                $contador++;
            }
        }

        //Registrar en el log de Laravel
        Log::info("Comando ejecutado: {$contador} encuestas desactivadas por inactividad.");

        //Muestra el resultado en la consola
        $this->info("Desactivacion {$contador} encuestas por inactividad completada.");

        return self::SUCCESS;
    }
}
