<?php
// Controlador para las distintas vistas de resultados.

class ResultadosControlador extends Controlador
{
    public function publico()
    {
        $resultadoModelo = new ResultadosModelo();
        $resumen = $resultadoModelo->resumenPublico();
        $this->cargarVista('resultados/publico_vista', array('resumen' => $resumen), 'Resultados públicos');
    }

    public function participante()
    {
        exigirLogin();

        $codigoParticipante = isset($_GET['codigo']) ? (int) $_GET['codigo'] : 0;
        $datos = null;

        if ($codigoParticipante > 0) {
            $resultadoModelo = new ResultadosModelo();
            $datos = $resultadoModelo->resultadosDeParticipante($codigoParticipante);
            if (!$datos) {
                ponerMensaje('error', 'No existe ese participante.');
            }
        }

        $this->cargarVista('resultados/participante_vista', array(
            'codigoParticipante' => $codigoParticipante,
            'datos' => $datos,
        ), 'Resultados por participante');
    }

    public function admin()
    {
        exigirAdministrador();

        $resultadoModelo = new ResultadosModelo();
        $filas = $resultadoModelo->tablaAdmin();
        $this->cargarVista('resultados/admin_vista', array('filas' => $filas), 'Análisis completo');
    }
}
