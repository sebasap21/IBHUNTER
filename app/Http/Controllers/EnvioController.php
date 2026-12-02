<?php

namespace App\Http\Controllers;

use App\Mail\MessageRecive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EnvioController extends Controller
{
    /**
     * Procesa el formulario de contacto.
     */
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDACIÓN
        |--------------------------------------------------------------------------
        */

        $mensaje = $request->validate([
            'nombape'    => ['required', 'string', 'max:150'],
            'tlfFijo'    => ['required', 'string', 'regex:/^[0-9]+$/', 'max:30'],
            'telefono'   => ['required', 'string', 'regex:/^[0-9]+$/', 'max:30'],
            'email'      => ['required', 'email', 'max:150'],
            'empresa'    => ['required', 'string', 'max:150'],
            'rubro'      => ['required', 'string', 'max:100'],
            'ruc'        => ['required', 'string', 'max:11'],
            'cargo'      => ['required', 'string', 'max:150'],
            'cntPuestos' => ['required', 'integer', 'min:1'],
            'tipoPuesto' => ['required', 'string', 'max:100'],
            'mensaje'    => ['required', 'string', 'max:5000'],
            'terminos'   => ['required', 'accepted'],
        ], [
            'nombape.required' => 'El nombre y apellidos son obligatorios.',
            'nombape.max' => 'El nombre y apellidos no pueden superar los 150 caracteres.',

            'tlfFijo.required' => 'El teléfono fijo es obligatorio.',
            'tlfFijo.regex' => 'El teléfono fijo solo debe contener números.',
            'tlfFijo.max' => 'El teléfono fijo no puede superar los 30 caracteres.',

            'telefono.required' => 'El teléfono o celular es obligatorio.',
            'telefono.regex' => 'El teléfono o celular solo debe contener números.',
            'telefono.max' => 'El teléfono no puede superar los 30 caracteres.',

            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.max' => 'El correo electrónico no puede superar los 150 caracteres.',

            'empresa.required' => 'El nombre de la empresa es obligatorio.',
            'empresa.max' => 'El nombre de la empresa no puede superar los 150 caracteres.',

            'rubro.required' => 'El rubro de la empresa es obligatorio.',
            'rubro.max' => 'El rubro no puede superar los 100 caracteres.',

            'ruc.required' => 'El RUC de la empresa es obligatorio.',
            'ruc.max' => 'El RUC no puede superar los 11 caracteres.',

            'cargo.required' => 'El cargo solicitado es obligatorio.',
            'cargo.max' => 'El cargo no puede superar los 150 caracteres.',

            'cntPuestos.required' => 'La cantidad de puestos es obligatoria.',
            'cntPuestos.integer' => 'La cantidad de puestos debe ser un número entero.',
            'cntPuestos.min' => 'La cantidad de puestos debe ser como mínimo 1.',

            'tipoPuesto.required' => 'Debes seleccionar el tipo de puesto.',

            'mensaje.required' => 'El mensaje o requerimiento es obligatorio.',
            'mensaje.max' => 'El mensaje no puede superar los 5000 caracteres.',

            'terminos.required' => 'Debes aceptar la política de protección y tratamiento de datos.',
            'terminos.accepted' => 'Debes aceptar la política de protección y tratamiento de datos.',
        ]);


        /*
        |--------------------------------------------------------------------------
        | REGISTRO EN LOG
        |--------------------------------------------------------------------------
        */

        Log::info(
            'Formulario de contacto validado correctamente.',
            [
                'nombre' => $mensaje['nombape'],
                'email' => $mensaje['email'],
                'empresa' => $mensaje['empresa'],
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | ENVÍO DEL CORREO
        |--------------------------------------------------------------------------
        */

        try {

            Mail::to('alvaro2615ta@gmail.com')
                ->send(
                    new MessageRecive($mensaje)
                );


            /*
            |--------------------------------------------------------------------------
            | LOG DE ÉXITO
            |--------------------------------------------------------------------------
            */

            Log::info(
                'Correo del formulario de contacto enviado exitosamente.',
                [
                    'destinatario' => 'alvaro2615ta@gmail.com',
                    'remitente' => $mensaje['email'],
                    'empresa' => $mensaje['empresa'],
                ]
            );


            /*
            |--------------------------------------------------------------------------
            | REDIRECCIÓN EXITOSA
            |--------------------------------------------------------------------------
            */

            return redirect()
                ->route('contacto')
                ->with(
                    'success',
                    '¡Solicitud enviada correctamente! Nuestro equipo se pondrá en contacto contigo.'
                );

        } catch (\Throwable $e) {

            /*
            |--------------------------------------------------------------------------
            | REGISTRO DEL ERROR
            |--------------------------------------------------------------------------
            */

            Log::error(
                'Error al enviar el correo del formulario de contacto.',
                [
                    'error' => $e->getMessage(),
                    'archivo' => $e->getFile(),
                    'linea' => $e->getLine(),
                    'email' => $mensaje['email'] ?? null,
                    'empresa' => $mensaje['empresa'] ?? null,
                ]
            );


            /*
            |--------------------------------------------------------------------------
            | REDIRECCIÓN CON ERROR
            |--------------------------------------------------------------------------
            */

            return redirect()
                ->route('contacto')
                ->withInput()
                ->with(
                    'error',
                    'No se pudo enviar el requerimiento en este momento. Por favor, inténtalo nuevamente.'
                );
        }
    }
}