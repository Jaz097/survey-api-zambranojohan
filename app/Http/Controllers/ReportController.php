<?php

namespace App\Http\Controllers;


use App\Models\Survey;
use App\Models\Answer;
use Illuminate\Support\Facades\Cache; 

/**
 * Controlador para gestionar las preguntas asociadas a una encuesta.
 *
 * Permite crear, listar, editar y eliminar preguntas.
 * Cada encuesta puede tener múltiples preguntas, y solo su creador
 * puede modificarlas.
 */

class ReportController extends Controller
{
    /**
     * Generar y cachear el reporte de una encuesta.
     * Usa Redis para almacenar el resultado por 10 minutos.
     */
    public function surveyReport($survey_id)
    {
        //Clave única de cache para cada encuesta
        $cacheKey = "survey_report_{$survey_id}";

        //Si existe en cache, lo devuelve. Si no, lo genera y guarda.
        $reportData = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($survey_id) {

            $survey = Survey::with('questions')->find($survey_id);

            if (!$survey) {
                return null;
            }

            $report = [];

            // Total de usuarios únicos que respondieron esta encuesta
            $totalUsers = Answer::where('survey_id', $survey_id)
                ->distinct('user_id')
                ->count('user_id');

            // Recorrer cada pregunta para calcular métricas
            foreach ($survey->questions as $question) {
                $answers = Answer::where('question_id', $question->id)->get();

                $totalAnswers = $answers->count();
                $average = null;

                // Si es tipo rating, solo promediar valores numéricos
                if ($question->type === 'rating' && $totalAnswers > 0) {
                    $numericValues = $answers->pluck('value')
                        ->filter(function ($v) {
                            return is_numeric($v);
                        })
                        ->map(function ($v) {
                            return (float) $v;
                        });

                    $average = $numericValues->count() > 0
                        ? round($numericValues->avg(), 2)
                        : null;
                }

                // Agregar datos al reporte
                $report[] = [
                    'question_id' => $question->id,
                    'question_text' => $question->text,
                    'type' => $question->type,
                    'total_responses' => $totalAnswers,
                    'average_rating' => $average,
                ];
            }

            // Estructura del reporte final
            return [
                'survey' => [
                    'id' => $survey->id,
                    'title' => $survey->title,
                    'description' => $survey->description,
                ],
                'total_unique_users' => $totalUsers,
                'questions_report' => $report,
            ];
        });

        // Si la encuesta no existe
        if (!$reportData) {
            return response()->json(['message' => 'Encuesta no encontrada.'], 404);
        }

        //Respuesta final
        return response()->json([
            'message' => 'Reporte de la encuesta generado correctamente (con cache).',
            'data' => $reportData,
        ], 200);
    }
}
