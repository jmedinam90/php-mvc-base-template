<?php

require_once __DIR__ . '/../../../autoload.php';

use app\helpers\SessionGuard;

// =====================================================
// VALIDACIÓN DE SESIÓN (OBLIGATORIO)
// =====================================================

// Cargar configuración
$config = require __DIR__ . '/../../config/app.php';

// Valida:
// - sesión activa
// - sistema = SIAP
// - contexto correcto (sistemas / rh) desde la URL
SessionGuard::check($config['base_path']);

// =====================================================
// PROCESO DE VISTA
// =====================================================
// 1. Obtener parámetro view desde la petición
$view = $_GET['view'] ?? '';

// 2. Sanitizar parámetro (evita inyección de rutas)
$view = preg_replace('/[^a-zA-Z0-9_-]/', '', $view);

// =====================================================
// MAPA DE VISTAS (SESIÓN)
// =====================================================
// 3. Obtener mapa de vistas autorizado para el perfil activo
$VIEW_MAP = $_SESSION['view_map'] ?? [];

// =====================================================
// VALIDACIONES
// =====================================================
// 4. Validar que se haya recibido una vista
if ($view === '') {
    http_response_code(400);
    echo "<div class='alert alert-danger'>Vista no válida.</div>";
    exit;
}

// =====================================================
// VISTAS INTERNAS DEL SISTEMA
// =====================================================
// Estas vistas no dependen del menú dinámico ni del view_map.
$INTERNAL_VIEWS = [
    'Mi_cuenta' => [
        'url' => __DIR__ . '/../../views/pages/usuarios/MicuentaView.php',
        'permisos' => [
            'C' => 'N',
            'R' => 'S',
            'U' => 'S',
            'D' => 'N'
        ]
    ]
];

if (isset($INTERNAL_VIEWS[$view])) {
    $viewData = $INTERNAL_VIEWS[$view];

    $viewUrl = $viewData['url'] ?? null;

    $viewPermisos = $viewData['permisos'] ?? [
        'C' => 'N',
        'R' => 'N',
        'U' => 'N',
        'D' => 'N'
    ];

    if ($viewUrl === null || !file_exists($viewUrl)) {
        http_response_code(404);
        echo "<div class='alert alert-danger'>Archivo de vista no encontrado.</div>";
        exit;
    }

    $VIEW_PERMISOS = $viewPermisos;

    require $viewUrl;
    exit;
}

// 5. Validar que la vista exista dentro de las vistas autorizadas
if (!isset($VIEW_MAP[$view])) {
    http_response_code(403);
    echo "<div class='alert alert-danger'>No tiene permisos para acceder a esta vista.</div>";
    exit;
}

// =====================================================
// CONFIGURACIÓN DE VISTA
// =====================================================
// 6. Obtener configuración de la vista autorizada
$viewData = $VIEW_MAP[$view];

// 7. Obtener ruta física de la vista
$viewUrl = __DIR__ . $viewData['url'] ?? null;

// 8. Obtener permisos CRUD de la vista
$viewPermisos = $viewData['permisos'] ?? [
    'C' => 'N',
    'R' => 'N',
    'U' => 'N',
    'D' => 'N'
];

// =====================================================
// VALIDACIONES DE ARCHIVO
// =====================================================
// 9. Validar que exista el archivo físico de la vista
if ($viewUrl === null || !file_exists($viewUrl)) {
    http_response_code(404);
    echo "<div class='alert alert-danger'>Archivo de vista no encontrado.</div>";
    exit;
}

// =====================================================
// PERMISOS DE LA VISTA
// =====================================================
// 10. Exponer permisos CRUD para consumo dentro de la vista
$VIEW_PERMISOS = $viewPermisos;

// =====================================================
// RENDER
// =====================================================

// 11. Cargar la vista autorizada
require $viewUrl;