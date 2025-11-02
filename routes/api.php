<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\AnswerController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Rutas de la API
|--------------------------------------------------------------------------
|
| Aquí se definen todas las rutas del proyecto.
| Estas rutas son cargadas automáticamente por el RouteServiceProvider
| y están agrupadas bajo el middleware "api".
|
*/

/*
|--------------------------------------------------------------------------
| RUTAS DE AUTENTICACIÓN (Públicas)
|--------------------------------------------------------------------------
|
| Estas rutas no requieren autenticación.
| Permiten registrar un nuevo usuario y acceder con credenciales válidas.
|
*/
Route::post('/register', [AuthController::class, 'register']); // Registrar nuevo usuario
Route::post('/login', [AuthController::class, 'login']);       // Iniciar sesión y obtener token


/*
|--------------------------------------------------------------------------
| RUTAS PROTEGIDAS (Requieren autenticación con Sanctum)
|--------------------------------------------------------------------------
|
| Todas las rutas dentro de este grupo necesitan un token válido
| generado por Laravel Sanctum. Solo los usuarios autenticados pueden
| acceder a estas funcionalidades.
|
*/
Route::middleware('auth:sanctum')->group(function () {

    
    // CONTROLADOR DE AUTENTICACIÓN (LOGOUT)
    Route::post('/logout', [AuthController::class, 'logout']); // Cerrar sesión y revocar token

    
    // CONTROLADOR DE ENCUESTAS
    Route::get('/surveys', [SurveyController::class, 'index']);           // Listar encuestas del usuario o todas
    Route::post('/surveys', [SurveyController::class, 'store']);          // Crear nueva encuesta
    Route::get('/surveys/{id}', [SurveyController::class, 'show']);       // Mostrar una encuesta específica
    Route::put('/surveys/{id}', [SurveyController::class, 'update']);     // Actualizar una encuesta
    Route::delete('/surveys/{id}', [SurveyController::class, 'destroy']); // Eliminar una encuesta
    
    // CONTROLADOR DE PREGUNTAS
    Route::get('/surveys/{survey_id}/questions', [QuestionController::class, 'index']);           // Listar preguntas de una encuesta
    Route::post('/surveys/{survey_id}/questions', [QuestionController::class, 'store']);          // Crear una nueva pregunta
    Route::get('/surveys/{survey_id}/questions/{id}', [QuestionController::class, 'show']);       // Ver una pregunta específica
    Route::put('/surveys/{survey_id}/questions/{id}', [QuestionController::class, 'update']);     // Actualizar una pregunta
    Route::delete('/surveys/{survey_id}/questions/{id}', [QuestionController::class, 'destroy']); // Eliminar una pregunta

    // CONTROLADOR DE RESPUESTAS
    Route::post('/surveys/{survey_id}/answers', [AnswerController::class, 'store']); // Guardar respuestas
    Route::get('/surveys/{survey_id}/answers', [AnswerController::class, 'index']);  // Ver respuestas

    // CONTROLADOR DE REPORTES
    Route::get('/reports/survey/{id}', [ReportController::class, 'surveyReport']);
});
