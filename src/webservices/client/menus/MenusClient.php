<?php

namespace app\webservices\client\menus;

class MenusClient
{
    private $url;
    private $apiKey;

    public function __construct()
    {
        $this->url = 'http://' . getenv('AUTH_CONTAINER') . '/webservices/api/auth';
        $this->apiKey = getenv('AUTH_API_KEY');
    }

    public function loadMenuSistema($params)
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
            CURLOPT_POSTFIELDS => json_encode($params)
        ]);

        $response = curl_exec($curl);
        $curlError = curl_error($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);

        if ($response === false || $curlError !== '') {
            return [
                'status' => 'error',
                'code' => 503,
                'msj' => 'No fue posible conectar con el servicio de menús',
                'data' => null
            ];
        }

        $response = json_decode($response, true);

        if (!is_array($response)) {
            return [
                'status' => 'error',
                'code' => $httpCode,
                'msj' => 'Respuesta inválida del servicio de menús',
                'data' => null
            ];
        }

        return $response;
    }
}
