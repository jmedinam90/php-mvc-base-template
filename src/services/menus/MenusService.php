<?php

require_once __DIR__ . '/../../../autoload.php';
require_once __DIR__ . '/../../helpers/ServiceGuard.php';

use app\controllers\menus\MenusController;
use app\models\dto\menus\MenusDTO;

class MenusService
{
    public function __construct() {}

    public function loadMenuSistema()
    {
        $menusController = new MenusController();
        return json_encode($menusController->loadMenuSistema());
    }
}

$accion = $_POST['accion'] ?? null;

$menusService = new MenusService();

switch ($accion) {
    case 'loadMenuSistema':
        echo $menusService->loadMenuSistema();
        break;

    default:
        echo '{"status":"error", "msj": "Petición No Definida", "data":"null"}';
        break;
}
