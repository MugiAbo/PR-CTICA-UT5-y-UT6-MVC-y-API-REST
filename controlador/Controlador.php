<?php
// Controlador base para cargar una vista con cabecera y pie.

class Controlador
{
    public function cargarVista($rutaVista, $datos = array(), $titulo = '')
    {
        extract($datos);
        require __DIR__ . '/../vista/plantillas/cabecera.php';
        require __DIR__ . '/../vista/' . $rutaVista . '.php';
        require __DIR__ . '/../vista/plantillas/pie.php';
    }
}
