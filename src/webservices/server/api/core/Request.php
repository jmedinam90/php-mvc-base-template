<?php

namespace app\webservices\server\api\core;

class Request
{
    /**
     * Método HTTP recibido.
     * Servicio solicitado.
     * Headers recibidos en la petición.
     * API Key enviada por el sistema consumidor.
     * Body de la petición convertido a arreglo.
     * Dirección IP de origen.
     */
    private $method;
    private $url;
    private $headers;
    private $apiKey;
    private $body;
    private $ipOrigen;

    /**
     * Al instanciar Request, se obtiene toda la información
     * relevante de la petición HTTP y se almacena ordenadamente.
     */
    public function __construct()
    {
        // Obtiene el método HTTP utilizado.
        $this->method = $_SERVER['REQUEST_METHOD'] ?? '';

        // Obtiene el servicio solicitado desde el .htaccess.
        $this->url = isset($_GET['url']) ? trim($_GET['url'], '/') : '';

        // Obtiene todos los headers enviados.
        $this->headers = $this->getHeadersRequest();

        // Obtiene la API Key enviada por el cliente.
        $this->apiKey = $this->headers['X-API-KEY'] ?? '';

        // Obtiene el body JSON y lo convierte en arreglo.
        $this->body = $this->getJsonBody();

        // Obtiene la IP de origen de la petición.
        $this->ipOrigen = $_SERVER['REMOTE_ADDR'] ?? '';
    }

    /**
     * Obtiene todos los headers de la petición.
     */
    private function getHeadersRequest()
    {
        // Si el servidor soporta getallheaders().
        if (function_exists('getallheaders')) {
            return getallheaders();
        }

        // Construcción manual de headers.
        $headers = [];
        foreach ($_SERVER as $key => $value) {
            // Solo se consideran variables HTTP_*.
            if (strpos($key, 'HTTP_') === 0) {
                // Convierte: HTTP_X_API_KEY a: X-API-KEY
                $header = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($key, 5)))));
                $headers[$header] = $value;
            }
        }

        return $headers;
    }

    /**
     * Obtiene el body JSON enviado por el cliente.
     */
    private function getJsonBody()
    {
        // Obtiene el contenido crudo de la petición.
        $input = file_get_contents('php://input');

        // Si no existe contenido.
        if ($input === false || trim($input) === '') {
            return [];
        }

        // Convierte JSON a arreglo PHP.
        $data = json_decode($input, true);
        // Si el JSON es inválido.
        if (json_last_error() !== JSON_ERROR_NONE) {
            return [];
        }

        return is_array($data) ? $data : [];
    }

    /**
     * Getters.
     */
    public function getMethod()
    {
        return $this->method;
    }

    public function getUrl()
    {
        return $this->url;
    }

    public function getHeaders()
    {
        return $this->headers;
    }

    public function getApiKey()
    {
        return $this->apiKey;
    }

    public function getBody()
    {
        return $this->body;
    }

    public function getIpOrigen()
    {
        return $this->ipOrigen;
    }
}