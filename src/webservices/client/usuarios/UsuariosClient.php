<?php

namespace app\webservices\client\usuarios;

class UsuariosClient
{
    private $url;
    private $apiKey;

    public function __construct()
    {
        $this->url = 'http://' . getenv('AUTH_CONTAINER') . '/webservices/api/usuario';
        $this->apiKey = getenv('AUTH_API_KEY');
    }

    public function usuarioCliente($usuario)
    {
        $curl = curl_init($this->url);

        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json',
                'X-API-KEY: ' . $this->apiKey
            ],
            CURLOPT_POSTFIELDS => json_encode($usuario)
        ]);

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_error($curl);

        curl_close($curl);

        if ($response === false || $curlError !== '') {
            return [
                'status' => 'error',
                'code' => 503,
                'msj' => 'No fue posible conectar con el servicio de autenticación',
                'data' => null
            ];
        }

        $response = json_decode($response, true);

        if (!is_array($response)) {
            return [
                'status' => 'error',
                'code' => $httpCode,
                'msj' => 'Respuesta inválida del servicio de autenticación',
                'data' => null
            ];
        }

        return $response;
    }
}