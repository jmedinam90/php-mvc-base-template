<?php

namespace app\controllers\micuenta;

use app\helpers\SessionHelper;
use app\webservices\client\usuarios\UsuariosClient;

// use app\controllers\bitacoramovimientos\BitacoramovimientosController;
use app\logger\Logger;

class MicuentaController
{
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
    
    public function mostrarDatos() {
        SessionHelper::isLogged();
        $rspt = ['status' => 'success', 'msj' => 'Consulta Exitosa', 'data' => null];

        $data['nombre'] = $_SESSION['user']['nombre'];
        $data['paterno'] = $_SESSION['user']['paterno'];
        $data['materno'] = $_SESSION['user']['materno'];
        $data['telefono'] = $_SESSION['user']['telefono'];
        $data['correo'] = $_SESSION['user']['correo'];
        $data['cveServidorp'] = $_SESSION['user']['empleado']['cveServidorp'];
        $data['usuario'] = $_SESSION['user']['usuario'];
        
        // $rspt["data"] = $_SESSION["user"];
        $rspt['data'] = $data;

        return $rspt;
    }

    public function guardarPerfil($perfil, $claveSistema = 'SIAP', $connect = null,)
    {
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];
        
        SessionHelper::isLogged();
        $perfil['idUsuario'] = $_SESSION['user']['idUsuario'];
        $perfil['usuario'] = $_SESSION['user']['usuario'];

        try {
            $claveSistema = getenv('APP_KEY');
            $idUsuario = (int) ($perfil['idUsuario'] ?? 0);
            $usuario = (int) ($perfil['usuario'] ?? '');
            $telefono = trim((string) ($perfil['telefono'] ?? ''));
            $correo = trim((string) ($perfil['correo'] ?? ''));

            // 1. Validar datos
            if ($idUsuario <= 0) {
                throw new \Exception('Usuario no válido');
            }

            if ($telefono === '' && $correo === '') {
                throw new \Exception('Debe ingresar teléfono o correo');
            }

            $usuario = [
                'accion' => 'guardarPerfil',
                'idUsuario' => trim($idUsuario),
                'usuario' => trim($usuario),
                'telefono' => trim($telefono),
                'correo' => trim($correo),
                'claveSistema' => $claveSistema,
                'ipOrigen' => $this->obtenerIpCliente()
            ];
            
            // 2. Enviar datos para actualizar
            $usuarioClient = new UsuariosClient();
            $rsptUsuario = $usuarioClient->usuarioCliente($usuario);
            if ($rsptUsuario['status'] !== 'success') {
                throw new \Exception($rsptUsuario['msj']);
            }

            // 3. Actualizar sesión si aplica
            $_SESSION['user']['telefono'] = $telefono;
            $_SESSION['user']['correo'] = $correo;

            $rspt['status'] = 'success';
            $rspt['msj'] = 'Perfil actualizado correctamente';
            $rspt['data'] = [
                'idUsuario' => $idUsuario
            ];
        } catch (\Exception $e) {
            if ($connect !== null && $connect->inTransaction()) {
                $connect->rollBack();
            }
            
            $rspt['msj'] = $e->getMessage();
        }

        return $rspt;
    }

    public function cambiarPasswd($passwd, $connect = null)
    {
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];

        try {
            SessionHelper::isLogged();
            
            $idUsuario = (int) $_SESSION['user']['idUsuario'];
            $claveSistema = getenv('APP_KEY');

            // 1. Validar datos
            if ($idUsuario <= 0) {
                throw new \Exception('Usuario no válido');
            }

            if ($passwd === '') {
                throw new \Exception('Debe ingresar contraseña');
            }

            $usuario = [
                'accion' => 'cambiarPasswd',
                'idUsuario' => trim($idUsuario),
                'passwd' => trim($passwd),
                'claveSistema' => $claveSistema,
                'ipOrigen' => $this->obtenerIpCliente()
            ];

            $usuarioClient = new UsuariosClient();
            $rsptUsuario = $usuarioClient->usuarioCliente($usuario);
            if ($rsptUsuario["status"] !== "success") {
                throw new \Exception("No se pudo actualizar la contraseña");                
            }
            
            $rspt = ['status' => 'success', 'msj' => 'Usuario actalizado correctamente', 'data' => ""];
        } catch (\Exception $e) {
            if ($connect !== null && $connect->inTransaction()) {
                $connect->rollBack();
            }

            $rspt['msj'] = $e->getMessage();
        }

        return $rspt;
    }
}
