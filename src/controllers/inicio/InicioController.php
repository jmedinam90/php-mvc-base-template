<?php

namespace app\controllers\inicio;

use app\helpers\SessionHelper;
use app\helpers\UtilityHelper;

use app\models\dao\sistemas\SistemasDAO;
use app\models\dto\sistemas\SistemasDTO;

use app\models\dao\usuarios\UsuariosDAO;
use app\models\dto\usuarios\UsuariosDTO;

use app\models\dao\select\SelectDAO;

class InicioController
{
    public function dataProfile()
    {
        $rspt = ['status' => 'error', 'msj' => '', 'data' => null];

        try {
            SessionHelper::isLogged();

            $user = $_SESSION['user'] ?? [];
            $system = $_SESSION['system'] ?? [];
            $perfiles = $user['perfiles'] ?? [];
            $viewMap = $_SESSION['view_map'] ?? [];
            $perfilActivo = $user['perfilActivo'] ?? [];

            $nombreUsuario = trim(($user['nombre'] ?? '') . ' ' . ($user['paterno'] ?? '') . ' ' . ($user['materno'] ?? ''));
            if ($nombreUsuario === '') {
                $nombreUsuario = $user['usuario'] ?? 'Usuario';
            }

            $perfil = $perfilActivo['nombrePerfil'] ?? 'Sin perfil activo';
            $nombreSistema = $_SESSION["system"]["nombreSistema"];
            
            $ultimoLogin = 'Sin registro';
            
            $totalPerfiles = count($perfiles);
            $totalVistas = count($viewMap);
            $adscripcion = $user['empleado']['nombreAdscripcion'] ?? 'Sin adscripción';

            $rspt['status'] = 'success';
            $rspt['msj'] = 'Consulta exitosa';
            $rspt['data'] = [
                'nombreUsuario' => $nombreUsuario,
                'perfil' => $perfil,
                'sistema' => $nombreSistema,
                'totalPerfiles' => $totalPerfiles,
                'totalVistas' => $totalVistas,
                'ultimoLogin' => $ultimoLogin,
                'adscripcion' => $adscripcion
            ];
        } catch (\Exception $e) {
            $rspt['msj'] = $e->getMessage();
        }

        return $rspt;
    }
}
