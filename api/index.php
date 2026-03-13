<?php
// API REST

require_once __DIR__ . '/../config/inicio.php';
InstalacionModelo::inicializar();

header('Content-Type: application/json; charset=utf-8');

function responderApi($estado, $datos)
{
    http_response_code($estado);
    echo json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

$pathInfo = isset($_SERVER['PATH_INFO']) ? trim($_SERVER['PATH_INFO'], '/') : '';
$segmentos = $pathInfo === '' ? array() : explode('/', $pathInfo);
$cuestionarioModelo = new CuestionarioModelo();

try {
    if (empty($segmentos)) {
        responderApi(200, array(
            'message' => 'API Salud en Primera Persona',
            'endpoints' => array(
                '/api/index.php/cuestionarios/{tipo}/{codigo}',
                '/api/index.php/usuarios/{codigo}/cuestionarios',
                '/api/index.php/respuestas',
            ),
        ));
    }

    if ($segmentos[0] === 'cuestionarios' && count($segmentos) === 3) {
        $tipo = $segmentos[1];
        $codigoParticipante = (int) $segmentos[2];

        $definicion = $cuestionarioModelo->obtenerDefinicion($tipo);
        if (!$definicion) {
            responderApi(404, array('code' => 404, 'message' => 'Cuestionario no encontrado'));
        }

        $datos = $cuestionarioModelo->obtenerDatos($tipo, $codigoParticipante);
        if (!$datos) {
            responderApi(404, array('code' => 404, 'message' => 'No hay respuestas para ese participante'));
        }

        responderApi(200, $datos);
    }

    if ($segmentos[0] === 'usuarios' && count($segmentos) === 3 && $segmentos[2] === 'cuestionarios') {
        $codigoParticipante = (int) $segmentos[1];
        $datos = $cuestionarioModelo->obtenerRespuestasDeUnUsuario($codigoParticipante);
        if (!$datos['participante']) {
            responderApi(404, array('code' => 404, 'message' => 'Participante no encontrado'));
        }
        responderApi(200, $datos);
    }

    if ($segmentos[0] === 'respuestas' && count($segmentos) === 1) {
        if (!esAdministrador()) {
            responderApi(403, array('code' => 403, 'message' => 'Solo un administrador puede consultar todo el conjunto de respuestas'));
        }

        responderApi(200, $cuestionarioModelo->obtenerTodasLasRespuestas());
    }

    responderApi(404, array('code' => 404, 'message' => 'Endpoint no encontrado'));
} catch (Throwable $e) {
    responderApi(500, array('code' => 500, 'message' => 'Error interno del servidor', 'developer_info' => $e->getMessage()));
}
