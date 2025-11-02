<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controlador para gestionar las preguntas asociadas a una encuesta.
 *
 * Permite crear, listar, editar y eliminar preguntas.
 * Cada encuesta puede tener múltiples preguntas, y solo su creador
 * puede modificarlas.
 */
class QuestionController extends Controller
{
    /**
     * Mostrar todas las preguntas de una encuesta
     */
    public function index($survey_id)
    {
        $survey = Survey::find($survey_id);

        if (!$survey) {
            return response()->json(['message' => 'Encuesta no encontrada'], 404);
        }

        $questions = $survey->questions;

        return response()->json([
            'message' => 'Preguntas de la encuesta.',
            'data' => $questions
        ], 200);
    }

    /**
     * Crear una nueva pregunta
     */
    public function store(Request $request, $survey_id)
    {
        $survey = Survey::find($survey_id);

        if (!$survey) {
            return response()->json(['message' => 'Encuesta no encontrada.'], 404);
        }

        // Solo el creador de la encuesta puede agregar preguntas
        if ($survey->created_by !== Auth::id()) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $validated = $request->validate([
            'text' => 'required|string',
            'type' => 'required|in:text,select,rating'
        ]);

        $question = Question::create([
            'survey_id' => $survey->id,
            'text' => $validated['text'],
            'type' => $validated['type'],
        ]);

        return response()->json([
            'message' => 'Pregunta creada correctamente.',
            'data' => $question
        ], 201);
    }

    /**
     * Mostrar una pregunta específica
     */
    public function show($survey_id, $id)
    {
        $question = Question::where('survey_id', $survey_id)
                            ->where('id', $id)
                            ->first();

        if (!$question) {
            return response()->json(['message' => 'Pregunta no encontrada.'], 404);
        }

        return response()->json([
            'message' => 'Detalles de la pregunta.',
            'data' => $question
        ], 200);
    }

    /**
     * Actualizar una pregunta
     */
    public function update(Request $request, $survey_id, $id)
    {
        $question = Question::where('survey_id', $survey_id)
                            ->where('id', $id)
                            ->first();

        if (!$question) {
            return response()->json(['message' => 'Pregunta no encontrada.'], 404);
        }

        $survey = $question->survey;

        if ($survey->created_by !== Auth::id()) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $validated = $request->validate([
            'text' => 'sometimes|string',
            'type' => 'sometimes|in:text,select,rating'
        ]);

        $question->update($validated);

        return response()->json([
            'message' => 'Pregunta actualizada correctamente.',
            'data' => $question
        ], 200);
    }

    /**
     * Eliminar una pregunta
     */
    public function destroy($survey_id, $id)
    {
        $question = Question::where('survey_id', $survey_id)
                            ->where('id', $id)
                            ->first();

        if (!$question) {
            return response()->json(['message' => 'Pregunta no encontrada.'], 404);
        }

        $survey = $question->survey;

        if ($survey->created_by !== Auth::id()) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $question->delete();

        return response()->json(['message' => 'Pregunta eliminada correctamente.'], 200);
    }
}
