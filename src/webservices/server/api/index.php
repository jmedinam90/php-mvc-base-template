<?php

use app\webservices\server\api\core\Request;
use app\webservices\server\api\core\Response;
use app\webservices\server\api\core\Router;
use app\webservices\server\api\core\ApiKeyValidator;

require_once dirname(__DIR__, 4) . '/autoload.php';

try {
    // Headers base para responder como API JSON.
    header('Content-Type: application/json; charset=utf-8');

    // Crea el objeto Request con la información de la petición.
    $dataRequest = new Request();

    // Crea el Router encargado de ubicar el servicio solicitado.
    $router = new Router($dataRequest);
    $claseServicio = $router->resolve();

    // Si el servicio no existe, se rechaza la petición.
    if ($claseServicio === null) {
        Response::json(404, 'error', 'Servicio no encontrado.', null);
    }

    // Valida que la API Key exista y tenga acceso al servicio solicitado.
    $apiKeyValidator = new ApiKeyValidator();
    $apiKeyValidator->validate($dataRequest);

    // Instancia el Webservice correspondiente.
    $webservice = new $claseServicio($dataRequest);

    // El Webservice atiende la petición internamente.
    $webservice->request();
} catch (Throwable $e) {
    $code = $e->getCode() ?: 500;
    $msj = $e->getMessage();

    Response::json($code, 'error', $msj, null);
}
