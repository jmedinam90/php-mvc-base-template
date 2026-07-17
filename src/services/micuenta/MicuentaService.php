<?php

require_once __DIR__ . '/../../../autoload.php';

use app\helpers\SessionGuard;
use app\controllers\micuenta\MicuentaController;
use app\helpers\SessionHelper;

// Se agrega para sesiones y su validacion
$config = require __DIR__ . '/../../config/app.php';
SessionGuard::check($config['base_path']);

class MicuentaService
{
    public function __construct() {}
    
    public function mostrarDatos()
    {
        $micuentaController = new MicuentaController();
        return json_encode($micuentaController->mostrarDatos());
    }
    
    public function guardarPerfil($perfil)
    {
        $micuentaController = new MicuentaController();
        return json_encode($micuentaController->guardarPerfil($perfil));
    }

    public function cambiarPasswd($passwd)
    {
        $micuentaController = new MicuentaController();
        return json_encode($micuentaController->cambiarPasswd($passwd));
    }
}


$passwd = $_POST['passwd'] ?? null;
$correo = $_POST['correo'] ?? null;
$telefono = $_POST['telefono'] ?? null;

$accion = $_POST['accion'] ?? null;

$micuentaService = new MicuentaService();

switch ($accion) {   
    case 'mostrarDatos':
        echo $micuentaService->mostrarDatos();
        break;
    
    case 'guardarPerfil':
        $perfil['telefono'] = $telefono;
        $perfil['correo'] = $correo;
        echo $micuentaService->guardarPerfil($perfil);
        break;

    case 'cambiarPasswdPerfil':
        echo $micuentaService->cambiarPasswd($passwd);
        break;

    default:
        echo '{"status":"error", "msj": "Petición No Definida", "data":"null"}';
        break;
}
