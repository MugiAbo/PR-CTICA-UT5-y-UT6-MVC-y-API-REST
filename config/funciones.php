<?php
// Funciones  para usar en todo el proyecto.

function escapar($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function url($controlador, $accion = 'index', $parametros = array())
{
    $datos = array_merge(array('controller' => $controlador, 'action' => $accion), $parametros);
    return 'index.php?' . http_build_query($datos);
}

function redirigir($ruta)
{
    header('Location: ' . $ruta);
    exit;
}

function ponerMensaje($tipo, $texto)
{
    $_SESSION['mensajes'][$tipo] = $texto;
}

function sacarMensaje($tipo)
{
    if (!isset($_SESSION['mensajes'][$tipo])) {
        return null;
    }

    $mensaje = $_SESSION['mensajes'][$tipo];
    unset($_SESSION['mensajes'][$tipo]);
    return $mensaje;
}

function usuarioActual()
{
    return isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
}

function haySesion()
{
    return isset($_SESSION['usuario']);
}

function esAdministrador()
{
    return haySesion() && isset($_SESSION['usuario']['nombre_rol']) && $_SESSION['usuario']['nombre_rol'] === 'administrador';
}

function exigirLogin()
{
    if (!haySesion()) {
        ponerMensaje('error', 'Debes iniciar sesión primero.');
        redirigir(url('login', 'index'));
    }
}

function exigirAdministrador()
{
    if (!esAdministrador()) {
        ponerMensaje('error', 'No tienes permisos para entrar aquí.');
        redirigir(url('login', 'prohibido'));
    }
}

function formatearNumero($numero, $decimales = 2)
{
    if ($numero === null || $numero === false || $numero === '') {
        return '-';
    }

    return number_format((float) $numero, $decimales, ',', '.');
}
