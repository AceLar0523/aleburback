<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// Importa el controlador que acabamos de crear
use App\Http\Controllers\Api\QuestionnaireResponseController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ... (aquí pueden estar tus otras rutas como /user)

// Esta es la ruta para guardar las respuestas del Test Rápido
Route::post('/questionnaire-responses', [QuestionnaireResponseController::class, 'store']);
