<?php

// =====================================================
// VALIDACIÓN DE SESIÓN
// =====================================================
use app\helpers\SessionGuard;

// Cargar configuración
$config = require __DIR__ . '/config/app.php';

// Validación de sesión
SessionGuard::check($config['base_path']);

// =====================================================
// FLUJO HACIA EL SISTEMA
// -----------------------------------------------------
require_once __DIR__ . '/../src/views/layout/header.php';
require_once __DIR__ . '/../src/views/layout/navbar.php';
require_once __DIR__ . '/../src/views/layout/sidebar.php';
require_once __DIR__ . '/../src/views/layout/workspace.php';
require_once __DIR__ . '/../src/views/layout/footer.php';
// =====================================================
exit;
