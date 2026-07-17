<?php

require_once __DIR__ . '/../../../autoload.php';
require_once __DIR__ . '/../../helpers/ServiceGuard.php';

use app\controllers\inicio\InicioController;

class InicioService
{
    public function dataProfile()
    {
        $inicioController = new InicioController();
        return json_encode($inicioController->dataProfile());
    }
}

$accion = $_POST['accion'] ?? null;

$inicioService = new InicioService();

switch ($accion) {
    case 'dataProfile':
        echo $inicioService->dataProfile();
        break;

    default:
        echo '{"status":"error", "msj":"Petición no definida", "data":null}';
        break;
}