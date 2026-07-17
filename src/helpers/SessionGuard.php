<?php

namespace app\helpers;

class SessionGuard
{
    public static function check(string $basePath = ''): void
    {
        SessionHelper::startSession();

        $loginUrl = rtrim($basePath, '/') . '/login.php';

        if (!SessionHelper::isLogged()) {
            header("Location: {$loginUrl}");
            exit;
        }

        $claveSistema = $_SESSION['system']['claveSistema'] ?? null;

        if (empty($claveSistema)) {
            SessionHelper::destroySession();
            header("Location: {$loginUrl}");
            exit;
        }
    }
}
