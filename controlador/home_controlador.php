<?php
// Controlador de la portada.

class HomeControlador extends Controlador
{
    public function index()
    {
        $resultadoModelo = new ResultadosModelo();
        $resumen = $resultadoModelo->resumenPublico();

        $this->cargarVista('home/index_vista', array('resumen' => $resumen), 'Inicio');
    }
}
