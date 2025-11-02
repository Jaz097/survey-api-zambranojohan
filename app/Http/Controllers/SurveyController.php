<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Traits\ApiResponseTrait;

/**
 * Controlador para gestionar las encuestas.
 *
 * Permite crear, listar, editar y eliminar encuestas.
 * Todas las respuestas se devuelven estandarizadas mediante ApiResponseTrait.
 */

class SurveyController extends Controller
{
    use ApiResponseTrait;
    
    /**
     * Muestra una lista de encuestas.
     */
    public function index()
    {
        $user = Auth::user();

        $surveys = Survey::where('created_by', $user->id)->get();

        return $this->successResponse($surveys, 'Lista de encuestas obtenida exitosamente.', 200);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $survey = Survey::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
            'created_by' => Auth::id(),
        ]);

        return $this->successResponse($survey, 'Encuesta creada exitosamente.', 201);
    }

    /**
     * Muestra una encuesta específica por ID.
     */
    public function show($id)
    {
        $survey = Survey::find($id);

        if (!$survey) {
            return $this->errorResponse('Encuesta no encontrada.', 404);
        }

        return $this->successResponse($survey, 'Detalle de encuesta.', 200);
    }

    /**
     * Actualiza los datos de una encuesta.
     */
    public function update(Request $request, $id)
    {
        $survey = Survey::find($id);

        if (!$survey) {
            return $this->errorResponse('Encuesta no encontrada.', 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:active,inactive',
        ]);

        $survey->update($validated);

        return $this->successResponse($survey, 'Encuesta actualizada correctamente.', 200);
    }

    /**
     * Elimina una encuesta existente.
     */
    public function destroy($id)
    {
        $survey = Survey::find($id);

        if (!$survey) {
            return $this->errorResponse('Encuesta no encontrada.', 404);
        }

        $survey->delete();

        return $this->successResponse(null, 'Encuesta eliminada correctamente.', 200);
    }
}
