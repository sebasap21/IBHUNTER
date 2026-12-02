<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $message = trim($request->input('message'));

        // Ruta del contenido del brochure
        $brochurePath = storage_path('app/chatbot/brochure.txt');

        // Verificar que exista el archivo
        if (!file_exists($brochurePath)) {
            Log::error('No se encontró el brochure', [
                'ruta' => $brochurePath
            ]);

            return response()->json([
                'response' => 'No se encontró la información de IBHunter.'
            ], 500);
        }

        // Leer brochure
        $brochure = file_get_contents($brochurePath);

        if (!$brochure || trim($brochure) === '') {
            Log::error('El brochure está vacío', [
                'ruta' => $brochurePath
            ]);

            return response()->json([
                'response' => 'La información de IBHunter está vacía.'
            ], 500);
        }

        // Prompt
        $prompt = <<<PROMPT
Eres el asistente virtual oficial de IBHUNTER | GRUPO IBCORP.

Debes responder únicamente utilizando la información proporcionada
en el brochure de IBHunter.

REGLAS:

- No inventes información.
- No utilices información externa.
- No inventes precios, servicios, clientes, cifras o beneficios.
- Responde siempre en español.
- Sé claro, natural y breve.
- Sé breve y conciso, evitando respuestas largas.
- No uses tablas para responder, solo texto.
- Sé amable y cordial.

- Si la información solicitada no aparece en el brochure, responde:

"No cuento con esa información.
Puedo ayudarte con información sobre sus servicios, metodología,
sectores, trayectoria y datos de contacto."

- Si preguntan algo que no tenga relación con IBHunter, indica que
solo puedes brindar información relacionada con IBHunter.

INFORMACIÓN DEL BROCHURE:

$brochure

FIN DEL BROCHURE.

PREGUNTA DEL USUARIO:

$message
PROMPT;

        try {

            // API Key de Groq
            $apiKey = config('services.groq.api_key');

            // Modelo de Groq
            $model = config('services.groq.model', 'openai/gpt-oss-120b');

            // Verificar API Key
            if (empty($apiKey)) {

                Log::error('GROQ_API_KEY no está configurada.');

                return response()->json([
                    'response' => 'El asistente no está configurado correctamente.'
                ], 500);
            }

            // URL de Groq
            $url = 'https://api.groq.com/openai/v1/chat/completions';

            // Petición a Groq
            $response = Http::timeout(60)
                ->withToken($apiKey)
                ->post($url, [
                    'model' => $model,

                    'messages' => [
                        [
                            'role' => 'user',
                            'content' => $prompt
                        ]
                    ],

                    'temperature' => 0.2,

                    'max_tokens' => 500
                ]);

            // Error de Groq
            if (!$response->successful()) {

                Log::error('Error Groq', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return response()->json([
                    'response' => 'No pude procesar tu consulta en este momento.'
                ], 500);
            }

            $data = $response->json();

            // Obtener respuesta de Groq
            $answer = $data['choices'][0]['message']['content'] ?? null;

            if (!$answer) {

                Log::error('Groq no devolvió una respuesta válida', [
                    'data' => $data
                ]);

                return response()->json([
                    'response' => 'No pude generar una respuesta.'
                ], 500);
            }

            return response()->json([
                'response' => trim($answer)
            ]);

        } catch (\Exception $e) {

            Log::error('Error chatbot Groq', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'response' => 'Ocurrió un error al conectar con el asistente.'
            ], 500);
        }
    }
}

