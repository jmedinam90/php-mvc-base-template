<?php

namespace app\helpers;

class SessionHelper
{
    /**
     * - SESSION_NAME: evita que SIAP comparta sesión con otros sistemas.
     * - SESSION_PATH: limita la cookie al aplicativo, por ejemplo /siap.
     */
    public static function startSession()
    {
        if (session_status() === PHP_SESSION_NONE) {

            session_name(getenv('SESSION_NAME') ?: 'APPSESSID');

            session_set_cookie_params([
                "lifetime" => 0, // La cookie vive hasta cerrar navegador
                "path"     => getenv('SESSION_PATH') ?: "/", // Ej: /siap
                "domain"   => "",
                "secure"   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
                "httponly" => true,
                "samesite" => "Lax"
            ]);

            ini_set("session.use_only_cookies", 1);
            ini_set("session.use_strict_mode", 1);

            session_start();
        }
    }

    /**
     * - session_regenerate_id(true): evita fijación de sesión.
     * - lastActivity: base para cerrar sesión por inactividad.
     */
    public static function setUserSession($data)
    {
        self::startSession();

        session_regenerate_id(true);

        $_SESSION["user"] = $data["user"];
        $_SESSION["system"] = $data["system"]; // Aqui lleva el contexto
        $_SESSION["ipOrigen"] = $data["ipOrigen"]; // Aqui lleva el contexto
        $_SESSION["loggedIn"] = true;

        // Se usará después para validar inactividad
        $_SESSION["lastActivity"] = time();
    }

    /**
     * Valida si existe sesión activa.
     */
    public static function isLogged()
    {
        self::startSession();

        return isset($_SESSION["loggedIn"]) && $_SESSION["loggedIn"] === true;
    }

    /**
     * Esto se puede llamar después desde el guard del index.php
     * cuando la sesión siga siendo válida.
     */
    public static function refreshActivity()
    {
        self::startSession();

        $_SESSION["lastActivity"] = time();
    }

    /**
     * Obtiene la última actividad registrada.
     */
    public static function getLastActivity()
    {
        self::startSession();

        return $_SESSION["lastActivity"] ?? null;
    }

    /**
     * Destruye la sesión actual.
     * respetando SESSION_PATH porque la cookie debe borrarse
     */
    public static function destroySession()
    {
        self::startSession();

        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();

            setcookie(session_name(), '', [
                "expires"  => time() - 42000,
                "path"     => $params["path"],
                "domain"   => $params["domain"],
                "secure"   => $params["secure"],
                "httponly" => $params["httponly"],
                "samesite" => $params["samesite"] ?? "Lax"
            ]);
        }

        session_destroy();
    }
}
