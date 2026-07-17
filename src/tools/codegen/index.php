<?php

/*
|--------------------------------------------------------------------------
| Generador de código del proyecto
|--------------------------------------------------------------------------
| Ubicación esperada:
| tools/codegen/index.php
|
| Este archivo debe ejecutarse preferentemente desde consola:
| php tools/codegen/index.php
*/

// Descomentar si se desea bloquear ejecución desde navegador.
// if (php_sapi_name() !== 'cli') {
//     exit('Este script solo puede ejecutarse desde consola.');
// }

$lineBreak = php_sapi_name() === 'cli' ? PHP_EOL : '<br>';

/*
|--------------------------------------------------------------------------
| Carga de dependencias del generador
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../../../autoload.php';

$requiredFiles = [
    __DIR__ . '/core/DatabaseReader.php',
    __DIR__ . '/core/FileWriter.php',
    __DIR__ . '/core/NameResolver.php',
    __DIR__ . '/generate/DtoGenerator.php',
    __DIR__ . '/generate/DaoGenerator.php',
    __DIR__ . '/generate/ControllerGenerator.php',
    __DIR__ . '/generate/ServiceGenerator.php',
];

foreach ($requiredFiles as $file) {
    if (file_exists($file)) {
        require_once $file;
    }
}

/*
|--------------------------------------------------------------------------
| Configuración principal
|--------------------------------------------------------------------------
*/
$projectName = 'app';

$generateDtos        = false;
$generateDaos        = false;
$generateControllers = false;
$generateServices    = false;

/*
|--------------------------------------------------------------------------
| Rutas base
|--------------------------------------------------------------------------
| Este archivo está en:
| tools/codegen/index.php
|
| Entonces:
| __DIR__              -> /tools/codegen
| __DIR__ . '/../..'   -> raíz del proyecto
*/
$projectRoot = realpath(__DIR__ . '/../../..');
$srcPath     = $projectRoot . '/src';

/*
|--------------------------------------------------------------------------
| Tablas a incluir o excluir
|--------------------------------------------------------------------------
| Si includeTables va vacío, toma todas las tablas detectadas.
*/
$includeTables = [
    'menus_usuarios'
    // 'menus_perfiles'
    // 'menus'
    // 'usuarios_perfiles'
    // 'datos_empleados'
    // 'usuarios'
    // 'personas'
    // 'perfiles'
    // 'sistemas'
    // 'adscripciones'
    // 'tipos_adscripciones'
];

$excludeTables = [
    'permisos',
    'acciones',
    'bitacora_movimientos'
    // 'bitacora_movimientos',
];

/*
|--------------------------------------------------------------------------
| Configuración compartida con los generadores
|--------------------------------------------------------------------------
*/
$config = [
    'project_name' => $projectName,
    'namespace'    => 'app',
    'project_root' => $projectRoot,
    'src_path'     => $srcPath,
];

echo '=============================================' . $lineBreak;
echo ' GENERADOR DE CÓDIGO DEL PROYECTO' . $lineBreak;
echo '=============================================' . $lineBreak;
echo 'Namespace: ' . $config['namespace'] . $lineBreak;
echo 'Raíz: ' . $projectRoot . $lineBreak;
echo 'SRC: ' . $srcPath . $lineBreak;
echo '---------------------------------------------' . $lineBreak;

try {
    if (!class_exists('DatabaseReader')) {
        throw new \Exception('No se encontró DatabaseReader. Verifica la carpeta tools/codegen/core.');
    }

    $tables = DatabaseReader::getTables();

    if (empty($tables)) {
        exit('No se encontraron tablas en la base de datos.' . $lineBreak);
    }

    if (!empty($includeTables)) {
        $filteredTables = [];

        foreach ($tables as $table) {
            if (in_array($table, $includeTables)) {
                $filteredTables[] = $table;
            }
        }

        $tables = $filteredTables;
    }

    if (!empty($excludeTables)) {
        $filteredTables = [];

        foreach ($tables as $table) {
            if (!in_array($table, $excludeTables)) {
                $filteredTables[] = $table;
            }
        }

        $tables = $filteredTables;
    }

    if (empty($tables)) {
        exit('No hay tablas para procesar.' . $lineBreak);
    }

    echo 'Tablas detectadas: ' . count($tables) . $lineBreak;
    echo '---------------------------------------------' . $lineBreak;

    foreach ($tables as $table) {
        echo '[Tabla] ' . $table . $lineBreak;

        if ($generateDtos && class_exists('DtoGenerator')) {
            DtoGenerator::generate($config, $table);
        }

        if ($generateDaos && class_exists('DaoGenerator')) {
            DaoGenerator::generate($config, $table);
        }

        if ($generateControllers && class_exists('ControllerGenerator')) {
            ControllerGenerator::generate($config, $table);
        }

        if ($generateServices && class_exists('ServiceGenerator')) {
            ServiceGenerator::generate($config, $table);
        }

        echo '---------------------------------------------' . $lineBreak;
    }

    echo 'Proceso finalizado correctamente.' . $lineBreak;
    echo '=============================================' . $lineBreak;
} catch (\Exception $e) {
    echo '[ERROR] ' . $e->getMessage() . $lineBreak;
}

