<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use App\Models\Answer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Events\SurveyAnswered;

class AnswerController extends Controller
{
    /**
     * Guarda o actualiza las respuestas de un usuario autenticado
     * para una encuesta específica.
     *
     * Lógica:
     * - Valida que la encuesta exista y esté activa.
     * - Evita duplicados actualizando si ya existe una respuesta.
     * - Dispara el evento SurveyAnswered una vez completado el proceso.
     */
    public function store(Request $request, $survey_id)
    {
        $survey = Survey::find($survey_id);

        if (!$survey) {
            return response()->json(['message' => 'Encuesta no encontrada.'], 404);
        }

        // Solo se puede responder encuestas activas
        if ($survey->status !== 'active') {
            return response()->json(['message' => 'Esta encuesta no está activa.'], 403);
        }

        $validated = $request->validate([
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|integer|exists:questions,id',
            'answers.*.value' => 'required|string',
        ]);

        $user_id = Auth::id();
        $responses = [];

        foreach ($validated['answers'] as $answerData) {
            // Evitar respuestas duplicadas del mismo usuario
            $existing = Answer::where('user_id', $user_id)
                ->where('survey_id', $survey_id)
                ->where('question_id', $answerData['question_id'])
                ->first();

            if ($existing) {
                // Si ya respondió, actualizamos la respuesta
                $existing->update(['value' => $answerData['value']]);
                $responses[] = $existing;
            } else {
                // Si no, la creamos
                $responses[] = Answer::create([
                    'user_id' => $user_id,
                    'survey_id' => $survey_id,
                    'question_id' => $answerData['question_id'],
                    'value' => $answerData['value'],
                ]);
            }
        }


        event(new SurveyAnswered($user_id, $survey_id));

        return response()->json([
            'message' => 'Respuestas guardadas correctamente.',
            'data' => $responses
        ], 201);
    }

    /**
     * Mostrar todas las respuestas de una encuesta
     */
    public function index($survey_id)
    {
        $survey = Survey::find($survey_id);

        if (!$survey) {
            return response()->json(['message' => 'Encuesta no encontrada.'], 404);
        }

        $answers = Answer::where('survey_id', $survey_id)
            ->with(['question', 'user'])
            ->get();

        return response()->json([
            'message' => 'Respuestas de la encuesta.',
            'data' => $answers
        ], 200);
    }
}
