<?php

namespace app\webservices\servidor\servicios\auth;

use app\webservices\servidor\api\core\Request;
use app\webservices\servidor\api\core\Response;

use app\models\dto\usuarios\UsuariosDTO;
use app\controllers\auth\AuthController;

use app\controllers\menus\MenusController;

class AuthWebservice
{
    // Información de la petición HTTP.
    private Request $dataRequest;

    public function __construct(Request $dataRequest)
    {
        $this->dataRequest = $dataRequest;
    }

    private function login($usuarioDto, $extraLogin) 
    {
        $authController = new AuthController();
        return $authController->login($usuarioDto, $extraLogin);
    }

    private function loadMenuSistema($menu)
    {
        $menusCtrl = new MenusController();
        return $menusCtrl->loadMenuSistema($menu);
    }

    // Punto de entrada del servicio.
    public function request()
    {
        $body = $this->dataRequest->getBody();
        
        $accion = $body['accion'] ?? null;
        $idUsuario = $body["idUsuario"] ?? null;
        $usuario = $body['usuario'] ?? null;
        $passwd = $body['passwd'] ?? null;
        $idPerfil = $body['idPerfil'] ?? null;
        $idSistema = $body['idSistema'] ?? null;
        $claveSistema = $body['claveSistema'] ?? null;
        $ipOrigen = $body["ipOrigen"] ?? null;

        $usuarioDto = new UsuariosDTO();
        $usuarioDto->setUsuario($usuario);
        $usuarioDto->setPasswd($passwd);

        switch ($accion) {
            case 'login':
                $extraLogin["claveSistema"] = $claveSistema;
                $extraLogin["ipOrigen"] = $ipOrigen;

                $resultado = $this->login($usuarioDto, $extraLogin);

                Response::json(200, $resultado['status'], $resultado['msj'], $resultado['data']);
                break;

            case 'loadMenuSistema':
                $menu["idUsuario"] = $idUsuario;
                $menu["idSistema"] = $idSistema;
                $menu["idPerfil"] = $idPerfil;
                $menu["claveSistema"] = $claveSistema;

                $resultado = $this->loadMenuSistema($menu);

                Response::json(200, $resultado['status'], $resultado['msj'], $resultado['data']);
                break;

            default:
                Response::json(400, 'error', 'Petición no definida.', null);
                break;
        }
    }
}
