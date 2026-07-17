<?php

class FileWriter
{
    private static function lineBreak()
    {
        return php_sapi_name() === 'cli' ? PHP_EOL : '<br>';
    }

    public static function createIfNotExists($filePath, $content)
    {
        $lb = self::lineBreak();

        if (file_exists($filePath)) {
            echo "  [SKIP] Ya existe: {$filePath}{$lb}";
            return false;
        }

        $directory = dirname($filePath);

        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
            echo "  [DIR] Carpeta creada: {$directory}{$lb}";
        }

        $result = file_put_contents($filePath, $content);

        if ($result === false) {
            echo "  [ERROR] No se pudo crear: {$filePath}{$lb}";
            return false;
        }

        echo "  [OK] Archivo creado: {$filePath}{$lb}";
        return true;
    }
}
