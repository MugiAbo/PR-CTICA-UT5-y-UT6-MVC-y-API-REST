<?php
// FrontController.
// Lee controller y action desde la URL y carga el controlador correspondiente.

require_once __DIR__ . '/config/inicio.php';
InstalacionModelo::inicializar();

$nombreControlador = isset($_GET['controller']) ? trim($_GET['controller']) : 'home';
$accion = isset($_GET['action']) ? trim($_GET['action']) : 'index';

if (!preg_match('/^[a-zA-Z0-9_]+$/', $nombreControlador) || !preg_match('/^[a-zA-Z0-9_]+$/', $accion)) {
    http_response_code(404);
    echo 'Ruta no válida';
    exit;
}

$archivoControlador = __DIR__ . '/controlador/' . $nombreControlador . '_controlador.php';
$claseControlador = ucfirst($nombreControlador) . 'Controlador';

if (!file_exists($archivoControlador)) {
    http_response_code(404);
    echo 'Controlador no encontrado';
    exit;
}

require_once $archivoControlador;

if (!class_exists($claseControlador)) {
    http_response_code(404);
    echo 'Clase del controlador no encontrada';
    exit;
}

$controlador = new $claseControlador();

if (!method_exists($controlador, $accion)) {
    http_response_code(404);
    echo 'Acción no encontrada';
    exit;
}

$controlador->$accion();
