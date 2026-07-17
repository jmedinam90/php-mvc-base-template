<?php

namespace app\controllers\auth;

use app\helpers\DaoHelper;
use app\helpers\UtilityHelper;
use app\helpers\SessionHelper;

use app\models\dao\select\SelectDAO;
// use app\controllers\bitacoramovimientos\BitacoramovimientosController;
use app\webservices\client\auth\AuthClient;

class AuthController {
    public function __construct() { }

    public static function obtenerIpCliente(): string
    {
        if (!empty($_SERVER['HTTP_X_REAL_IP'])) {
            return $_SERVER['HTTP_X_REAL_IP'];
        }

        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0]);
        }

        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    public function login($login)
    {
        $claveSistema = getenv('APP_KEY');
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];
        if (!isset($login['usuario']) || trim($login['usuario']) === '' || !isset($login['passwd']) || trim($login['passwd']) === '') {
            $rspt['msj'] = 'Usuario y contraseña requeridas';
            return $rspt;
        }

        try {
            // $bitacoramovimientosCtrl = new BitacoramovimientosController();
            $usuario = [
                'accion' => 'login',
                'usuario' => trim($login['usuario']),
                'passwd' => trim($login['passwd']),
                'claveSistema' => $claveSistema,
                'ipOrigen' => $this->obtenerIpCliente()
            ];

            $authClient = new AuthClient();
            $rsptAuth = $authClient->authCliente($usuario);
            if ($rsptAuth['status'] !== 'success') {
                throw new \Exception($rsptAuth['msj']);
            }

            // $bitacoramovimientosCtrl = new BitacoramovimientosController();
            // $bitacoramovimientosCtrl->agregarBitacora(1, 'success', 'INGRESO AL SISTEMA', 'JSON', $_SESSION['user'], null, $extra);

            SessionHelper::setUserSession($rsptAuth['data']);

            $rspt['status'] = 'success';
            $rspt['msj'] = 'Sesión creada correctamente';
            $rspt['data'] = null;
        } catch (\Exception $e) {
            $rspt['msj'] = $e->getMessage();
        }

        return $rspt;
    }

    public function selectPerfilesSistema() {
        SessionHelper::isLogged();
        
        $perfiles = [];

        if (count($_SESSION['user']['perfiles']) > 1) {
            $_SESSION['user']['perfilActivo'] = null;
        }
        
        if (isset($_SESSION['user']['perfilActivo']['nombrePerfil'])) {
            $perfiles[] = $_SESSION['user']['perfilActivo']['nombrePerfil'];
        } else {
            for ($i = 0; $i < count($_SESSION['user']['perfiles']); $i++) {
                $perfiles[] = $_SESSION['user']['perfiles'][$i]['nombrePerfil'];
            }
        }

        $rspt['status'] = 'success';
        $rspt['msj'] = 'Consulta exitosa';
        $rspt['data'] = $perfiles;
        $rspt['totalCount'] = count($perfiles);
        $rspt['perfilActivo'] = isset($_SESSION['user']['perfilActivo']['nombrePerfil']);
        
        return $rspt;
    }
    
    public function selectPerfilSistema($perfil) {
        SessionHelper::isLogged();
        $rspt = ['status' => 'error', 'msj' => 'Perfil no encontrado', 'data' => null];

        if (trim($perfil) === '') {
            $rspt['msj'] = 'Perfil no válido';
            return $rspt;
        }

        $perfiles = $_SESSION['user']['perfiles'] ?? [];

        for ($i = 0; $i < count($perfiles); $i++) {
            if ($perfiles[$i]['nombrePerfil'] === $perfil) {
                $_SESSION['user']['perfilActivo'] = $perfiles[$i];

                $rspt['status'] = 'success';
                $rspt['msj'] = 'Perfil seleccionado correctamente';
                $rspt['data'] = ['nombrePerfil' => $perfiles[$i]['nombrePerfil']];

                return $rspt;
            }
        }
        
        return $rspt;
    }

    public function limpiarPerfilSistema()
    {
        SessionHelper::isLogged();

        unset($_SESSION['user']['perfilActivo']);
        unset($_SESSION['user']['menus']);
        unset($_SESSION['user']['vistas']);
        unset($_SESSION['user']['permisos']);

        $rspt['status'] = 'success';
        $rspt['msj'] = 'Perfil limpiado correctamente';
        $rspt['data'] = null;
        
        return $rspt;
    }

    public function logout()
    {
        $rspt = ['status' => 'error', 'msj' => '', 'redirect' => null];
        try {
            $redireccion = 'login.php';

            // $bitacoramovimientosCtrl = new BitacoramovimientosController();
            // $bitacoramovimientosCtrl->agregarBitacora(2, 'success', 'CERRAR SESIÓN', 'TEXTO', 'Usuario salio del sistema', null, null, true);

            SessionHelper::destroySession();

            $rspt['status'] = 'success';
            $rspt['msj'] = 'Sesión cerrada correctamente';
            $rspt['redirect'] = $redireccion;
        } catch (\Exception $e) {
            $rspt['msj'] = $e->getMessage();
        }
    
        return $rspt;
    }
}