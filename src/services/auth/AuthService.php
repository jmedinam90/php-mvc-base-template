<?php

require_once __DIR__ . '/../../../autoload.php';

use app\controllers\auth\AuthController;

class AuthService {
    public function __construct() {}

    public function login($login)
    {
        $authController = new AuthController();
        return json_encode($authController->login($login));
    }

    public function selectPerfilesSistema()
    {
        $authController = new AuthController();
        return json_encode($authController->selectPerfilesSistema());
    }

    public function logout()
    {
        $authController = new AuthController();
        return json_encode($authController->logout());
    }
}

$accion = $_POST['accion'] ?? null;
$usuario = $_POST['usuario'] ?? null;
$passwd = $_POST['passwd'] ?? null;
$perfil = $_POST['perfil'] ?? null;

$authService = new AuthService();

switch ($accion) {
    case 'login':
        $login["usuario"] = $usuario;
        $login["passwd"] = $passwd;
        echo $authService->login($login);
        break;

    case 'selectPerfilesSistema':
        echo $authService->selectPerfilesSistema();
        break;

    case 'logout':
        echo $authService->logout();
        break;

    default:
        echo '{"status":"error", "msj": "Petición No Definida", "data":"null"}';
        break;
}
