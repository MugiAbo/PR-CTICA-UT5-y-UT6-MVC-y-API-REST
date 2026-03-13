<?php
// Modelo principal de los cuatro formularios.
// Define los campos, valida los datos y los guarda en su tabla.

class CuestionarioModelo
{
    public function obtenerDefiniciones()
    {
        return array(
            'actividad' => array(
                'tabla' => 'actividad',
                'titulo' => 'Cuestionario de actividad física',
                'campos' => array(
                    'AcF1' => array('label' => 'Días de actividad vigorosa', 'tipo' => 'number', 'min' => 0, 'max' => 7, 'step' => 1),
                    'AcF2' => array('label' => 'Minutos de actividad vigorosa (-1 si no sabe)', 'tipo' => 'number', 'min' => -1, 'max' => 1440, 'step' => 1, 'nullable' => true),
                    'AcF3' => array('label' => 'Días de actividad moderada', 'tipo' => 'number', 'min' => 0, 'max' => 7, 'step' => 1),
                    'AcF4' => array('label' => 'Minutos de actividad moderada (-1 si no sabe)', 'tipo' => 'number', 'min' => -1, 'max' => 1440, 'step' => 1, 'nullable' => true),
                    'AcF5' => array('label' => 'Días de caminata', 'tipo' => 'number', 'min' => 0, 'max' => 7, 'step' => 1),
                    'AcF6' => array('label' => 'Minutos de caminata (-1 si no sabe)', 'tipo' => 'number', 'min' => -1, 'max' => 1440, 'step' => 1, 'nullable' => true),
                    'AcF7' => array('label' => 'Minutos sentado en un día hábil (-1 si no sabe)', 'tipo' => 'number', 'min' => -1, 'max' => 1440, 'step' => 1, 'nullable' => true),
                ),
            ),
            'alimentacion' => array(
                'tabla' => 'alimentacion',
                'titulo' => 'Cuestionario de hábitos alimentarios',
                'campos' => array(
                    'Ali1' => array('label' => 'Usa aceite de oliva como grasa principal para cocinar', 'tipo' => 'bool'),
                    'Ali2' => array('label' => 'Consume dos o más cucharadas de aceite de oliva al día', 'tipo' => 'bool'),
                    'Ali3' => array('label' => 'Consume dos o más raciones de verdura al día', 'tipo' => 'bool'),
                    'Ali4' => array('label' => 'Consume tres o más piezas de fruta al día', 'tipo' => 'bool'),
                    'Ali5' => array('label' => 'Consume menos de una ración diaria de carnes rojas o embutidos', 'tipo' => 'bool'),
                    'Ali6' => array('label' => 'Consume menos de una ración diaria de mantequilla, margarina o nata', 'tipo' => 'bool'),
                    'Ali7' => array('label' => 'Consume menos de una bebida azucarada al día', 'tipo' => 'bool'),
                    'Ali8' => array('label' => 'Bebe tres o más vasos de vino por semana', 'tipo' => 'bool'),
                    'Ali9' => array('label' => 'Consume tres o más raciones de legumbres por semana', 'tipo' => 'bool'),
                    'Ali10' => array('label' => 'Consume tres o más raciones de pescado o marisco por semana', 'tipo' => 'bool'),
                    'Ali11' => array('label' => 'Consume repostería comercial menos de tres veces por semana', 'tipo' => 'bool'),
                    'Ali12' => array('label' => 'Consume frutos secos una o más veces por semana', 'tipo' => 'bool'),
                    'Ali13' => array('label' => 'Prefiere pollo, pavo o conejo frente a ternera, cerdo o salchichas', 'tipo' => 'bool'),
                    'Ali14' => array('label' => 'Consume sofrito dos o más veces por semana', 'tipo' => 'bool'),
                ),
            ),
            'sueno' => array(
                'tabla' => 'sueno',
                'titulo' => 'Cuestionario de hábitos del sueño',
                'campos' => array(
                    'Sue1' => array('label' => 'Hora habitual de acostarse', 'tipo' => 'time'),
                    'Sue2' => array('label' => 'Minutos que tarda en dormirse', 'tipo' => 'number', 'min' => 0, 'max' => 600, 'step' => 1),
                    'Sue3' => array('label' => 'Hora habitual de levantarse', 'tipo' => 'time'),
                    'Sue4' => array('label' => 'Horas dormidas reales por noche', 'tipo' => 'number', 'min' => 0, 'max' => 24, 'step' => 0.1),
                    'Sue5a' => array('label' => 'No poder conciliar el sueño en 30 min (0-3)', 'tipo' => 'scale'),
                    'Sue5b' => array('label' => 'Despertarse durante la noche o madrugada (0-3)', 'tipo' => 'scale'),
                    'Sue5c' => array('label' => 'Levantarse para ir al baño (0-3)', 'tipo' => 'scale'),
                    'Sue5d' => array('label' => 'No poder respirar bien (0-3)', 'tipo' => 'scale'),
                    'Sue5e' => array('label' => 'Toser o roncar ruidosamente (0-3)', 'tipo' => 'scale'),
                    'Sue5f' => array('label' => 'Sentir frío (0-3)', 'tipo' => 'scale'),
                    'Sue5g' => array('label' => 'Sentir demasiado calor (0-3)', 'tipo' => 'scale'),
                    'Sue5h' => array('label' => 'Tener pesadillas (0-3)', 'tipo' => 'scale'),
                    'Sue5i' => array('label' => 'Sufrir dolores (0-3)', 'tipo' => 'scale'),
                    'Sue5j' => array('label' => 'Otras razones (frecuencia 0-3)', 'tipo' => 'scale'),
                    'Sue5j_Desc' => array('label' => 'Descripción de otras razones', 'tipo' => 'textarea', 'nullable' => true),
                    'Sue6' => array('label' => 'Calidad subjetiva del sueño (0-3)', 'tipo' => 'scale'),
                    'Sue7' => array('label' => 'Uso de medicación para dormir (0-3)', 'tipo' => 'scale'),
                    'Sue8' => array('label' => 'Somnolencia diurna (0-3)', 'tipo' => 'scale'),
                    'Sue9' => array('label' => 'Problemas para mantener el entusiasmo (0-3)', 'tipo' => 'scale'),
                    'Sue10' => array('label' => 'Compañero/a de cama (0-3)', 'tipo' => 'scale'),
                ),
            ),
            'antropometrico' => array(
                'tabla' => 'antropometrico',
                'titulo' => 'Registro de valores antropométricos',
                'campos' => array(
                    'Ant1' => array('label' => 'Altura (cm)', 'tipo' => 'number', 'min' => 0, 'max' => 250, 'step' => 0.01),
                    'Ant2' => array('label' => 'Peso corporal (kg)', 'tipo' => 'number', 'min' => 0, 'max' => 500, 'step' => 0.01),
                    'Ant5' => array('label' => 'Perímetro de cintura (cm)', 'tipo' => 'number', 'min' => 0, 'max' => 300, 'step' => 0.01),
                    'Ant6' => array('label' => 'Perímetro de cadera (cm)', 'tipo' => 'number', 'min' => 0, 'max' => 300, 'step' => 0.01),
                    'Ant9' => array('label' => 'Pliegue cutáneo tricipital (mm)', 'tipo' => 'number', 'min' => 0, 'max' => 100, 'step' => 0.01),
                    'Ant10' => array('label' => 'Perímetro del brazo relajado (cm)', 'tipo' => 'number', 'min' => 0, 'max' => 100, 'step' => 0.01),
                    'Ant11' => array('label' => 'Perímetro muscular del brazo (cm)', 'tipo' => 'number', 'min' => 0, 'max' => 100, 'step' => 0.01),
                    'Ant12' => array('label' => 'Masa muscular total', 'tipo' => 'number', 'min' => 0, 'max' => 1000, 'step' => 0.01),
                    'Ant13' => array('label' => 'Grasa corporal total (%)', 'tipo' => 'number', 'min' => 0, 'max' => 100, 'step' => 0.01),
                    'Ant14' => array('label' => 'Hidratación corporal (%)', 'tipo' => 'number', 'min' => 0, 'max' => 100, 'step' => 0.01),
                    'Ant15' => array('label' => 'Grasa visceral', 'tipo' => 'number', 'min' => 0, 'max' => 100, 'step' => 1),
                    'Ant16' => array('label' => 'Masa ósea (kg)', 'tipo' => 'number', 'min' => 0, 'max' => 20, 'step' => 0.01),
                    'Ant17' => array('label' => 'Edad metabólica', 'tipo' => 'number', 'min' => 0, 'max' => 120, 'step' => 1),
                    'Ant18_BD' => array('label' => 'Masa muscular brazo derecho', 'tipo' => 'number', 'min' => 0, 'max' => 100, 'step' => 0.01),
                    'Ant18_BI' => array('label' => 'Masa muscular brazo izquierdo', 'tipo' => 'number', 'min' => 0, 'max' => 100, 'step' => 0.01),
                    'Ant18_PD' => array('label' => 'Masa muscular pierna derecha', 'tipo' => 'number', 'min' => 0, 'max' => 100, 'step' => 0.01),
                    'Ant18_PI' => array('label' => 'Masa muscular pierna izquierda', 'tipo' => 'number', 'min' => 0, 'max' => 100, 'step' => 0.01),
                    'Ant19_BD' => array('label' => 'Grasa brazo derecho', 'tipo' => 'number', 'min' => 0, 'max' => 100, 'step' => 0.01),
                    'Ant19_BI' => array('label' => 'Grasa brazo izquierdo', 'tipo' => 'number', 'min' => 0, 'max' => 100, 'step' => 0.01),
                    'Ant19_PD' => array('label' => 'Grasa pierna derecha', 'tipo' => 'number', 'min' => 0, 'max' => 100, 'step' => 0.01),
                    'Ant19_PI' => array('label' => 'Grasa pierna izquierda', 'tipo' => 'number', 'min' => 0, 'max' => 100, 'step' => 0.01),
                    'Ant20' => array('label' => 'Frecuencia cardíaca en reposo (lpm)', 'tipo' => 'number', 'min' => 0, 'max' => 250, 'step' => 1),
                    'Ant21' => array('label' => 'Observaciones', 'tipo' => 'textarea', 'nullable' => true),
                ),
            ),
        );
    }

    public function obtenerDefinicion($tipo)
    {
        $definiciones = $this->obtenerDefiniciones();
        return isset($definiciones[$tipo]) ? $definiciones[$tipo] : null;
    }

    public function obtenerDatos($tipo, $codigoParticipante)
    {
        $definicion = $this->obtenerDefinicion($tipo);
        if (!$definicion) {
            return null;
        }

        $sql = 'SELECT * FROM ' . $definicion['tabla'] . ' WHERE cod_participante = :codigo';
        $sentencia = Conectar::conexion()->prepare($sql);
        $sentencia->execute(array('codigo' => $codigoParticipante));
        $fila = $sentencia->fetch();
        return $fila ? $fila : null;
    }

    public function existe($tipo, $codigoParticipante)
    {
        return $this->obtenerDatos($tipo, $codigoParticipante) !== null;
    }

    public function obtenerEstados($codigoParticipante)
    {
        $estados = array();
        foreach ($this->obtenerDefiniciones() as $tipo => $definicion) {
            $estados[$tipo] = $this->existe($tipo, $codigoParticipante);
        }
        return $estados;
    }

    public function guardar($tipo, $codigoParticipante, $entrada)
    {
        $definicion = $this->obtenerDefinicion($tipo);
        if (!$definicion) {
            return array('ok' => false, 'errores' => array('Tipo de formulario no válido.'));
        }

        $resultadoValidacion = $this->validar($tipo, $entrada);
        if (!empty($resultadoValidacion['errores'])) {
            return array('ok' => false, 'errores' => $resultadoValidacion['errores'], 'datos' => $resultadoValidacion['datos']);
        }

        $datos = $resultadoValidacion['datos'];
        $datos['cod_participante'] = $codigoParticipante;

        $columnas = array_keys($datos);
        $marcadores = array();
        $actualizaciones = array();

        foreach ($columnas as $columna) {
            $marcadores[] = ':' . $columna;
            if ($columna !== 'cod_participante') {
                $actualizaciones[] = $columna . ' = VALUES(' . $columna . ')';
            }
        }

        $sql = 'INSERT INTO ' . $definicion['tabla'] . ' (' . implode(', ', $columnas) . ') VALUES (' . implode(', ', $marcadores) . ') ON DUPLICATE KEY UPDATE ' . implode(', ', $actualizaciones);
        $sentencia = Conectar::conexion()->prepare($sql);
        $sentencia->execute($datos);

        ResultadosModelo::recalcularParticipante($codigoParticipante);

        return array('ok' => true, 'errores' => array(), 'datos' => $datos);
    }

    public function validar($tipo, $entrada)
    {
        $definicion = $this->obtenerDefinicion($tipo);
        $errores = array();
        $datos = array();

        if (!$definicion) {
            return array('errores' => array('Formulario no encontrado.'), 'datos' => array());
        }

        foreach ($definicion['campos'] as $campo => $meta) {
            $valor = isset($entrada[$campo]) ? $entrada[$campo] : null;
            if (is_string($valor)) {
                $valor = trim($valor);
            }

            if (!empty($meta['nullable']) && ($valor === '' || $valor === null)) {
                $datos[$campo] = null;
                continue;
            }

            if ($meta['tipo'] === 'textarea') {
                $datos[$campo] = ($valor === '' || $valor === null) ? null : $valor;
                continue;
            }

            if ($meta['tipo'] === 'time') {
                if (!preg_match('/^\d{2}:\d{2}$/', (string) $valor) && !preg_match('/^\d{2}:\d{2}:\d{2}$/', (string) $valor)) {
                    $errores[] = 'El campo ' . $meta['label'] . ' no tiene una hora válida.';
                } else {
                    $datos[$campo] = strlen((string) $valor) === 5 ? $valor . ':00' : $valor;
                }
                continue;
            }

            if ($meta['tipo'] === 'bool' || $meta['tipo'] === 'scale' || $meta['tipo'] === 'number') {
                if ($valor === '' || $valor === null || !is_numeric((string) $valor)) {
                    $errores[] = 'El campo ' . $meta['label'] . ' debe ser numérico.';
                    continue;
                }

                $numero = strpos((string) $valor, '.') !== false ? (float) $valor : (int) $valor;

                if (isset($meta['min']) && $numero < $meta['min']) {
                    $errores[] = 'El campo ' . $meta['label'] . ' no puede ser menor que ' . $meta['min'] . '.';
                }
                if (isset($meta['max']) && $numero > $meta['max']) {
                    $errores[] = 'El campo ' . $meta['label'] . ' no puede ser mayor que ' . $meta['max'] . '.';
                }

                $datos[$campo] = $numero;
            }
        }

        return array('errores' => $errores, 'datos' => $datos);
    }

    public function obtenerTodasLasRespuestas()
    {
        $sql = 'SELECT p.*, a.*, al.*, s.*, an.*, c.*
                FROM participante p
                LEFT JOIN actividad a ON p.cod_participante = a.cod_participante
                LEFT JOIN alimentacion al ON p.cod_participante = al.cod_participante
                LEFT JOIN sueno s ON p.cod_participante = s.cod_participante
                LEFT JOIN antropometrico an ON p.cod_participante = an.cod_participante
                LEFT JOIN calificacion c ON p.cod_participante = c.cod_participante
                ORDER BY p.cod_participante';
        return Conectar::conexion()->query($sql)->fetchAll();
    }

    public function obtenerRespuestasDeUnUsuario($codigoParticipante)
    {
        $participanteModelo = new ParticipanteModelo();
        return array(
            'participante' => $participanteModelo->obtenerPorCodigo($codigoParticipante),
            'actividad' => $this->obtenerDatos('actividad', $codigoParticipante),
            'alimentacion' => $this->obtenerDatos('alimentacion', $codigoParticipante),
            'sueno' => $this->obtenerDatos('sueno', $codigoParticipante),
            'antropometrico' => $this->obtenerDatos('antropometrico', $codigoParticipante),
            'calificacion' => ResultadosModelo::obtenerCalificacion($codigoParticipante),
        );
    }
}
