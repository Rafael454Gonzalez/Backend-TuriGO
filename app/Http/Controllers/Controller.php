<?php

/**
 * ===========================================================
 * Archivo: Controller.php
 * ===========================================================
 *
 * Descripción:
 * Clase base abstracta para todos los controladores del sistema.
 * Proporciona métodos utilitarios para respuestas JSON uniformes.
 *
 * Responsabilidad:
 * Servir como clase padre de todos los controladores, ofreciendo
 * helpers para respuestas exitosas y de error con estructura
 * estándar: { success, message, data, errors }.
 *
 * Relación con otros archivos:
 * Todos los controladores del sistema extienden esta clase.
 *
 * Visible para el usuario:
 * No. Es una clase interna de infraestructura.
 */

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

abstract class Controller
{
    protected function success(mixed $data = null, string $message = 'Operación exitosa', int $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    protected function error(string $message = 'Error en la operación', int $code = 400, mixed $errors = null)
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if (!is_null($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }
}
