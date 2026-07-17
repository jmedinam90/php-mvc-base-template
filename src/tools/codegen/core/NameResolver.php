<?php

class NameResolver
{
    public static function getEntityName($table)
    {
        $table = strtolower($table);
        $table = str_replace("_", "", $table);

        return ucfirst($table);
    }

    public static function getFolderName($table)
    {
        return str_replace("_", "", strtolower($table));
    }

    public static function getDtoClass($table)
    {
        return self::getEntityName($table) . "DTO";
    }

    public static function getDaoClass($table)
    {
        return self::getEntityName($table) . "DAO";
    }

    public static function getControllerClass($table)
    {
        return self::getEntityName($table) . "Controller";
    }

    public static function getServiceClass($table)
    {
        return self::getEntityName($table) . "Service";
    }

    public static function getDtoNamespace($project, $table)
    {
        return $project . "\\models\\dto\\" . self::getFolderName($table);
    }

    public static function getDaoNamespace($project, $table)
    {
        return $project . "\\models\\dao\\" . self::getFolderName($table);
    }

    public static function getControllerNamespace($project, $table)
    {
        return $project . "\\controllers\\" . self::getFolderName($table);
    }

    public static function getServiceNamespace($project, $table)
    {
        return $project . "\\services\\app\\" . self::getFolderName($table);
    }

    public static function getDtoPath($srcPath, $table)
    {
        return $srcPath . "/models/dto/" . self::getFolderName($table) . "/" . self::getDtoClass($table) . ".php";
    }

    public static function getDaoPath($srcPath, $table)
    {
        return $srcPath . "/models/dao/" . self::getFolderName($table) . "/" . self::getDaoClass($table) . ".php";
    }

    public static function getControllerPath($srcPath, $table)
    {
        return $srcPath . "/controllers/" . self::getFolderName($table) . "/" . self::getControllerClass($table) . ".php";
    }

    public static function getServicePath($srcPath, $table)
    {
        return $srcPath . "/services/app/" . self::getFolderName($table) . "/" . self::getServiceClass($table) . ".php";
    }
}
