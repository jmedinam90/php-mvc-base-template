<?php

namespace app\helpers;

use app\helpers\SessionHelper;

class ServiceGuard
{
    public static function check()
    {
        SessionHelper::startSession();

        if (!SessionHelper::isLogged()) {
            http_response_code(401);

            echo json_encode(["status" => "error", "msj" => "Sesión no válida o expirada", "data" => null]);
            exit;
        }
    }
}
