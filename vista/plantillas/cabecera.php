<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escapar($titulo !== '' ? $titulo . ' | ' . NOMBRE_APLICACION : NOMBRE_APLICACION) ?></title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header class="cabecera">
    <div class="contenedor cabecera__flex">
        <div>
            <h1><?= escapar(NOMBRE_APLICACION) ?></h1>
            <p class="subtitulo">Proyecto Servidor.</p>
        </div>
        <nav>
            <ul class="menu">
                <li><a href="<?= escapar(url('home', 'index')) ?>">Inicio</a></li>
                <li><a href="<?= escapar(url('resultados', 'publico')) ?>">Resultados públicos</a></li>
                <?php if (haySesion()): ?>
                    <li><a href="<?= escapar(url('cuestionarios', 'selector')) ?>">Formularios</a></li>
                    <li><a href="<?= escapar(url('resultados', 'participante')) ?>">Resultados por participante</a></li>
                <?php endif; ?>
                <?php if (esAdministrador()): ?>
                    <li><a href="<?= escapar(url('resultados', 'admin')) ?>">Análisis</a></li>
                    <li><a href="<?= escapar(url('usuarios', 'listar')) ?>">Usuarios</a></li>
                <?php endif; ?>
                <?php if (haySesion()): ?>
                    <li><a href="<?= escapar(url('login', 'salir')) ?>">Salir (<?= escapar(usuarioActual()['nombre_usuario'] ?? '') ?>)</a></li>
                <?php else: ?>
                    <li><a href="<?= escapar(url('login', 'index')) ?>">Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
<main class="contenedor">
    <?php $mensajeOk = sacarMensaje('ok'); ?>
    <?php if ($mensajeOk): ?>
        <div class="mensaje mensaje--ok"><?= escapar($mensajeOk) ?></div>
    <?php endif; ?>
    <?php $mensajeError = sacarMensaje('error'); ?>
    <?php if ($mensajeError): ?>
        <div class="mensaje mensaje--error"><?= escapar($mensajeError) ?></div>
    <?php endif; ?>
