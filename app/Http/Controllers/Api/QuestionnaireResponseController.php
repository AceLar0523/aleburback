<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\QuestionnaireResponse; // Importa el modelo
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator; // Para validar los datos

class QuestionnaireResponseController extends Controller
{
    /**
     * Almacena una nueva respuesta de cuestionario en la base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // 1. Validar los datos que llegan del frontend
        $validator = Validator::make($request->all(), [
            // 'exists:questionnaires,id' comprueba que el ID exista en tu tabla 'questionnaires'
            'questionnaire_id' => 'required|integer|exists:questionnaires,id',

            'student_profile_id' => 'nullable|integer|exists:student_profiles,id', // Opcional
            'user_id' => 'nullable|integer|exists:users,id', // Opcional (si el usuario está logueado)

            'summary_score' => 'required|numeric',
            'raw' => 'required|json', // El frontend debe enviar esto como un string JSON
        ]);

        // Si la validación falla, devuelve un error 422
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // 2. Convertir 'raw' (JSON string) a un array si es necesario
        // El frontend Vue (con axios) generalmente envía 'raw' como un objeto,
        // y Laravel lo detecta. Pero si lo envía como string, lo parseamos.
        $data = $request->all();
        if (is_string($data['raw'])) {
            $data['raw'] = json_decode($data['raw'], true);
        }

        // 3. Crear el registro en la Base de Datos
        // Usamos create() gracias al $fillable que definimos en el Modelo
        try {
            $response = QuestionnaireResponse::create($data);

            // 4. Devolver una respuesta exitosa
            // Enviamos de vuelta el registro creado con un código 201 (Creado)
            return response()->json($response, 201);

        } catch (\Exception $e) {
            // Captura cualquier error de la base de datos
            return response()->json([
                'message' => 'Error al guardar la respuesta en la base de datos.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
