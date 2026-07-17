<?php

namespace app\helpers;

class UtilityHelper
{
    public static function formatDateTime($fecha)
    {
        if ($fecha === null || trim((string) $fecha) === "") {
            return null;
        }

        return date('d/m/Y H:i:s', strtotime($fecha));
    }

    public static function formatDate($fecha)
    {
        if ($fecha === null || trim((string) $fecha) === "") {
            return null;
        }

        return date('d/m/Y', strtotime($fecha));
    }

    public static function formatDateDB($fecha)
    {
        if ($fecha === null || trim((string) $fecha) === "") {
            return null;
        }

        return date('Y-m-d', strtotime($fecha));
    }
}
