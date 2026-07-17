<?php

namespace app\controllers\menus;

use app\models\dao\menus\MenusDAO;
use app\models\dto\menus\MenusDTO;

use app\models\dto\menusperfiles\MenusperfilesDTO;
use app\controllers\menusperfiles\MenusperfilesController;

use app\controllers\menususuarios\MenususuariosController;
use app\models\dto\menususuarios\MenususuariosDTO;

use app\helpers\ControllerHelper;
use app\helpers\ValidationHelper;
use app\helpers\SessionHelper;

use app\controllers\bitacoramovimientos\BitacoramovimientosController;
use app\config\database\DatabaseConnection;
use app\webservices\client\menus\MenusClient;

class MenusController
{
    public function __construct() { }

    public function loadMenuSistema()
    {
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];

        try {
            SessionHelper::isLogged();

            $params = [
                'accion' => 'loadMenuSistema',
                'idUsuario' => $_SESSION['user']['idUsuario'],
                'idPerfil' => $_SESSION['user']['perfilActivo']['idPerfil'],
                'claveSistema' => $_SESSION['system']['claveSistema'],
                'idSistema' => $_SESSION['user']['perfilActivo']['idSistema']
            ];
        
            $menusClient = new MenusClient();
            $rsptMenu = $menusClient->loadMenuSistema($params);
            if ($rsptMenu['status'] !== 'success') {
                throw new \Exception($rsptMenu['msj']);
            }

            $_SESSION['view_map'] = $rsptMenu['data']['view_map'];

            $rspt['status'] = 'success';
            $rspt['msj'] = $rsptMenu['msj'];
            $rspt['data'] = $rsptMenu['data']['menu'];
            $rspt['totalCount'] = count($rsptMenu['data']['menu']);
        } catch (\Exception $e) {
            $rspt['msj'] = $e->getMessage();
        }

        return $rspt;
    }
}
