<?php
// Inicia sesión y carga archivos básicos.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/Conectar.php';
require_once __DIR__ . '/../controlador/Controlador.php';
require_once __DIR__ . '/../modelo/usuario_modelo.php';
require_once __DIR__ . '/../modelo/login_modelo.php';
require_once __DIR__ . '/../modelo/participante_modelo.php';
require_once __DIR__ . '/../modelo/cuestionario_modelo.php';
require_once __DIR__ . '/../modelo/resultados_modelo.php';
require_once __DIR__ . '/../modelo/instalacion_modelo.php';
