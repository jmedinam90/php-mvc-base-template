<?php

spl_autoload_register(function ($class) {

    $prefix = 'app\\';
    $baseDir = __DIR__ . '/src/';

    $len = strlen($prefix);

    // Si la clase no pertenece al namespace base, salir
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    // Obtener clase relativa
    $relativeClass = substr($class, $len);

    // Convertir namespace a ruta
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    // Cargar archivo si existe
    if (file_exists($file)) {
        require_once $file;
    }
});
