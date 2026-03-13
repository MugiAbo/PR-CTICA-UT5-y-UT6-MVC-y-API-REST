<?php
// Controlador para seleccionar participante, abrir formularios y guardar respuestas.

class CuestionariosControlador extends Controlador
{
    public function selector()
    {
        exigirLogin();

        $codigoParticipante = isset($_GET['codigo']) ? (int) $_GET['codigo'] : 0;
        $participante = null;
        $estados = array();

        if ($codigoParticipante > 0) {
            $participanteModelo = new ParticipanteModelo();
            $participante = $participanteModelo->obtenerPorCodigo($codigoParticipante);

            if ($participante) {
                $cuestionarioModelo = new CuestionarioModelo();
                $estados = $cuestionarioModelo->obtenerEstados($codigoParticipante);
            } else {
                ponerMensaje('error', 'No existe ese participante.');
            }
        }

        $cuestionarioModelo = new CuestionarioModelo();
        $this->cargarVista('cuestionarios/selector_vista', array(
            'codigoParticipante' => $codigoParticipante,
            'participante' => $participante,
            'estados' => $estados,
            'definiciones' => $cuestionarioModelo->obtenerDefiniciones(),
        ), 'Selector de formularios');
    }

    public function formulario()
    {
        exigirLogin();

        $tipo = isset($_GET['tipo']) ? $_GET['tipo'] : '';
        $codigoParticipante = isset($_GET['codigo']) ? (int) $_GET['codigo'] : 0;

        $cuestionarioModelo = new CuestionarioModelo();
        $definicion = $cuestionarioModelo->obtenerDefinicion($tipo);

        $participanteModelo = new ParticipanteModelo();
        $participante = $participanteModelo->obtenerPorCodigo($codigoParticipante);

        if (!$definicion || !$participante) {
            ponerMensaje('error', 'Formulario no válido.');
            redirigir(url('cuestionarios', 'selector'));
        }

        $datosFormulario = $cuestionarioModelo->obtenerDatos($tipo, $codigoParticipante);
        if (!$datosFormulario) {
            $datosFormulario = array();
        }

        $this->cargarVista('cuestionarios/formulario_vista', array(
            'tipo' => $tipo,
            'codigoParticipante' => $codigoParticipante,
            'participante' => $participante,
            'definicion' => $definicion,
            'datosFormulario' => $datosFormulario,
            'errores' => array(),
        ), $definicion['titulo']);
    }

    public function guardar()
    {
        exigirLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirigir(url('cuestionarios', 'selector'));
        }

        $tipo = isset($_POST['tipo']) ? $_POST['tipo'] : '';
        $codigoParticipante = isset($_POST['codigo']) ? (int) $_POST['codigo'] : 0;

        $cuestionarioModelo = new CuestionarioModelo();
        $definicion = $cuestionarioModelo->obtenerDefinicion($tipo);

        $participanteModelo = new ParticipanteModelo();
        $participante = $participanteModelo->obtenerPorCodigo($codigoParticipante);

        if (!$definicion || !$participante) {
            ponerMensaje('error', 'No se pudo guardar el formulario.');
            redirigir(url('cuestionarios', 'selector'));
        }

        $resultado = $cuestionarioModelo->guardar($tipo, $codigoParticipante, $_POST);

        if ($resultado['ok']) {
            ponerMensaje('ok', 'Formulario guardado correctamente.');
            redirigir(url('cuestionarios', 'selector', array('codigo' => $codigoParticipante)));
        }

        $this->cargarVista('cuestionarios/formulario_vista', array(
            'tipo' => $tipo,
            'codigoParticipante' => $codigoParticipante,
            'participante' => $participante,
            'definicion' => $definicion,
            'datosFormulario' => $_POST,
            'errores' => $resultado['errores'],
        ), $definicion['titulo']);
    }
}
