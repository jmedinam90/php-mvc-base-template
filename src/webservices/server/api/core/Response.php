<?php

namespace app\webservices\server\api\core;

class Response
{
    /**
     * Envía una respuesta JSON estándar al cliente.
     */
    public static function json($code = 200, $status = 'success', $message = '', $data = null)
    {
        // Define el código HTTP real de la respuesta.
        http_response_code($code);

        // Indica que la respuesta será JSON con codificación UTF-8.
        header('Content-Type: application/json; charset=utf-8');

        // Estructura estándar que usará toda el API.
        $response = [
            'status' => $status,
            'code'   => $code,
            'msj'    => $message,
            'data'   => $data
        ];

        // Convierte el arreglo PHP a JSON y lo imprime.
        echo json_encode($response, JSON_UNESCAPED_UNICODE);

        // Detiene la ejecución para evitar que se imprima algo más.
        exit;
    }
}
