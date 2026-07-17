<?php

namespace app\webservices\server\api\core;

use Exception;

class ApiKeyValidator
{
    // API Keys permitidas y servicios a los que tienen acceso.
    private array $apiKeysPermitidas = [
        'IUFQMV91NElfMjAyNio=' => [
            'auth',
            'autorizacion'
        ]
    ];

    public function validate(Request $dataRequest)
    {
        // Obtiene la API Key enviada en el header X-API-KEY.
        $apiKey = $dataRequest->getApiKey();

        // Obtiene el servicio solicitado: auth, autorizacion, etc.
        $servicio = strtolower(trim($dataRequest->getUrl()));

        if (empty($apiKey)) {
            throw new Exception('API Key no proporcionada.', 401);
        }

        if (!isset($this->apiKeysPermitidas[$apiKey])) {
            throw new Exception('API Key inválida.', 403);
        }

        if (!in_array($servicio, $this->apiKeysPermitidas[$apiKey])) {
            throw new Exception('La API Key no tiene permiso para consumir este servicio.', 403);
        }

        return true;
    }
}
