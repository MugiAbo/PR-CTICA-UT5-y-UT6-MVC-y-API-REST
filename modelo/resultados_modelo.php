<?php
// Modelo para cálculos de calificaciones y consultas de resultados.

class ResultadosModelo
{
    public static function obtenerCalificacion($codigoParticipante)
    {
        $sentencia = Conectar::conexion()->prepare('SELECT * FROM calificacion WHERE cod_participante = :codigo');
        $sentencia->execute(array('codigo' => $codigoParticipante));
        $fila = $sentencia->fetch();
        return $fila ? $fila : null;
    }

    public static function reconstruirCalificaciones()
    {
        $participanteModelo = new ParticipanteModelo();
        $participantes = $participanteModelo->obtenerTodosLosCodigos();

        foreach ($participantes as $fila) {
            self::recalcularParticipante((int) $fila['cod_participante']);
        }
    }

    public static function recalcularParticipante($codigoParticipante)
    {
        $cuestionarioModelo = new CuestionarioModelo();
        $participanteModelo = new ParticipanteModelo();
        $participante = $participanteModelo->obtenerPorCodigo($codigoParticipante);

        if (!$participante) {
            return;
        }

        $actividad = $cuestionarioModelo->obtenerDatos('actividad', $codigoParticipante);
        $alimentacion = $cuestionarioModelo->obtenerDatos('alimentacion', $codigoParticipante);
        $sueno = $cuestionarioModelo->obtenerDatos('sueno', $codigoParticipante);
        $antropometrico = $cuestionarioModelo->obtenerDatos('antropometrico', $codigoParticipante);

        if (!$actividad && !$alimentacion && !$sueno && !$antropometrico) {
            return;
        }

        $datos = array(
            'cod_participante' => $codigoParticipante,
            'medas_total' => null,
            'medas_nivel' => null,
            'ipaq_met_total' => null,
            'ipaq_nivel' => null,
            'psqi_total' => null,
            'imc' => null,
            'imc_clasificacion' => null,
            'icc' => null,
            'riesgo_icc' => null,
            'ica' => null,
            'riesgo_ica' => null,
        );

        if ($alimentacion) {
            $medas = self::calcularMedas($alimentacion);
            $datos['medas_total'] = $medas['total'];
            $datos['medas_nivel'] = $medas['nivel'];
        }

        if ($actividad) {
            $ipaq = self::calcularIpaq($actividad);
            $datos['ipaq_met_total'] = $ipaq['total'];
            $datos['ipaq_nivel'] = $ipaq['nivel'];
        }

        if ($sueno) {
            $datos['psqi_total'] = self::calcularPsqi($sueno);
        }

        if ($antropometrico) {
            $antropometria = self::calcularAntropometria($antropometrico, $participante['sexo']);
            $datos['imc'] = $antropometria['imc'];
            $datos['imc_clasificacion'] = $antropometria['imc_clasificacion'];
            $datos['icc'] = $antropometria['icc'];
            $datos['riesgo_icc'] = $antropometria['riesgo_icc'];
            $datos['ica'] = $antropometria['ica'];
            $datos['riesgo_ica'] = $antropometria['riesgo_ica'];
        }

        $columnas = array_keys($datos);
        $marcadores = array();
        $actualizaciones = array();

        foreach ($columnas as $columna) {
            $marcadores[] = ':' . $columna;
            if ($columna !== 'cod_participante') {
                $actualizaciones[] = $columna . ' = VALUES(' . $columna . ')';
            }
        }

        $sql = 'INSERT INTO calificacion (' . implode(', ', $columnas) . ') VALUES (' . implode(', ', $marcadores) . ') ON DUPLICATE KEY UPDATE ' . implode(', ', $actualizaciones);
        $sentencia = Conectar::conexion()->prepare($sql);
        $sentencia->execute($datos);
    }

    public static function calcularMedas($alimentacion)
    {
        $total = 0;
        foreach ($alimentacion as $campo => $valor) {
            if (strpos($campo, 'Ali') === 0) {
                $total += (int) $valor;
            }
        }

        if ($total < 7) {
            $nivel = 'Baja';
        } elseif ($total <= 8) {
            $nivel = 'Moderada';
        } else {
            $nivel = 'Elevada';
        }

        return array('total' => $total, 'nivel' => $nivel);
    }

    public static function calcularIpaq($actividad)
    {
        $minutosVigorosa = isset($actividad['AcF2']) && $actividad['AcF2'] !== null ? (int) $actividad['AcF2'] : 0;
        $minutosModerada = isset($actividad['AcF4']) && $actividad['AcF4'] !== null ? (int) $actividad['AcF4'] : 0;
        $minutosCaminata = isset($actividad['AcF6']) && $actividad['AcF6'] !== null ? (int) $actividad['AcF6'] : 0;

        $vigorosa = ((int) $actividad['AcF1']) * max(0, $minutosVigorosa) * 8;
        $moderada = ((int) $actividad['AcF3']) * max(0, $minutosModerada) * 4;
        $caminata = ((int) $actividad['AcF5']) * max(0, $minutosCaminata) * 3.3;
        $total = (int) round($vigorosa + $moderada + $caminata);

        $diasTotales = (int) $actividad['AcF1'] + (int) $actividad['AcF3'] + (int) $actividad['AcF5'];

        $esAlto = (((int) $actividad['AcF1'] >= 3) && ($vigorosa >= 1500)) || ($diasTotales >= 7 && $total >= 3000);

        $esModerado = (((int) $actividad['AcF1'] >= 3) && ($minutosVigorosa >= 20))
            || ((((int) $actividad['AcF3'] + (int) $actividad['AcF5']) >= 5) && (($minutosModerada >= 30) || ($minutosCaminata >= 30)))
            || ($diasTotales >= 5 && $total >= 600);

        if ($esAlto) {
            $nivel = 'Alto';
        } elseif ($esModerado) {
            $nivel = 'Moderado';
        } else {
            $nivel = 'Bajo';
        }

        return array('total' => $total, 'nivel' => $nivel);
    }

    public static function calcularPsqi($sueno)
    {
        $item1 = (int) $sueno['Sue6'];

        $minutosDormirse = (int) $sueno['Sue2'];
        if ($minutosDormirse <= 15) {
            $q2 = 0;
        } elseif ($minutosDormirse <= 30) {
            $q2 = 1;
        } elseif ($minutosDormirse <= 60) {
            $q2 = 2;
        } else {
            $q2 = 3;
        }
        $item2 = self::mapaCeroSeis($q2 + (int) $sueno['Sue5a']);

        $horasDormidas = (float) $sueno['Sue4'];
        if ($horasDormidas > 7) {
            $item3 = 0;
        } elseif ($horasDormidas >= 6) {
            $item3 = 1;
        } elseif ($horasDormidas >= 5) {
            $item3 = 2;
        } else {
            $item3 = 3;
        }

        $horasEnCama = self::horasEntre((string) $sueno['Sue1'], (string) $sueno['Sue3']);
        $eficiencia = $horasEnCama > 0 ? ($horasDormidas / $horasEnCama) * 100 : 0;
        if ($eficiencia > 85) {
            $item4 = 0;
        } elseif ($eficiencia >= 75) {
            $item4 = 1;
        } elseif ($eficiencia >= 65) {
            $item4 = 2;
        } else {
            $item4 = 3;
        }

        $sumaItem5 = (int) $sueno['Sue5b'] + (int) $sueno['Sue5c'] + (int) $sueno['Sue5d'] + (int) $sueno['Sue5e']
            + (int) $sueno['Sue5f'] + (int) $sueno['Sue5g'] + (int) $sueno['Sue5h'] + (int) $sueno['Sue5i'] + (int) $sueno['Sue5j'];
        if ($sumaItem5 === 0) {
            $item5 = 0;
        } elseif ($sumaItem5 <= 9) {
            $item5 = 1;
        } elseif ($sumaItem5 <= 18) {
            $item5 = 2;
        } else {
            $item5 = 3;
        }

        $item6 = (int) $sueno['Sue7'];
        $item7 = self::mapaCeroSeis((int) $sueno['Sue8'] + (int) $sueno['Sue9']);

        return $item1 + $item2 + $item3 + $item4 + $item5 + $item6 + $item7;
    }

    public static function calcularAntropometria($antropometrico, $sexo)
    {
        $alturaCm = (float) $antropometrico['Ant1'];
        $pesoKg = (float) $antropometrico['Ant2'];
        $alturaM = $alturaCm / 100;
        $imc = $alturaM > 0 ? round($pesoKg / ($alturaM * $alturaM), 2) : null;

        if ($imc === null) {
            $clasificacionImc = null;
        } elseif ($imc < 18.5) {
            $clasificacionImc = 'Bajo peso';
        } elseif ($imc < 25) {
            $clasificacionImc = 'Normopeso';
        } elseif ($imc < 30) {
            $clasificacionImc = 'Sobrepeso';
        } else {
            $clasificacionImc = 'Obesidad';
        }

        $icc = (float) $antropometrico['Ant6'] > 0 ? round(((float) $antropometrico['Ant5']) / ((float) $antropometrico['Ant6']), 2) : null;
        $ica = $alturaCm > 0 ? round(((float) $antropometrico['Ant5']) / $alturaCm, 2) : null;

        $riesgoIcc = null;
        if ($icc !== null) {
            if ($sexo === 'Hombre') {
                $riesgoIcc = $icc > 1 ? 'Alto' : 'Normal';
            } else {
                $riesgoIcc = $icc > 0.9 ? 'Alto' : 'Normal';
            }
        }

        $riesgoIca = null;
        if ($ica !== null) {
            if ($ica < 0.5) {
                $riesgoIca = 'Saludable';
            } elseif ($ica <= 0.6) {
                $riesgoIca = 'Aumentado';
            } else {
                $riesgoIca = 'Alto';
            }
        }

        return array(
            'imc' => $imc,
            'imc_clasificacion' => $clasificacionImc,
            'icc' => $icc,
            'riesgo_icc' => $riesgoIcc,
            'ica' => $ica,
            'riesgo_ica' => $riesgoIca,
        );
    }

    private static function horasEntre($horaAcostarse, $horaLevantarse)
    {
        $inicio = strtotime($horaAcostarse);
        $fin = strtotime($horaLevantarse);
        if ($inicio === false || $fin === false) {
            return 0;
        }

        if ($fin <= $inicio) {
            $fin += 24 * 3600;
        }

        return ($fin - $inicio) / 3600;
    }

    private static function mapaCeroSeis($suma)
    {
        if ($suma === 0) {
            return 0;
        }
        if ($suma <= 2) {
            return 1;
        }
        if ($suma <= 4) {
            return 2;
        }
        return 3;
    }

    public function resumenPublico()
    {
        $conexion = Conectar::conexion();

        return array(
            'total_participantes' => (int) $conexion->query('SELECT COUNT(*) FROM participante')->fetchColumn(),
            'actividad' => (int) $conexion->query('SELECT COUNT(*) FROM actividad')->fetchColumn(),
            'alimentacion' => (int) $conexion->query('SELECT COUNT(*) FROM alimentacion')->fetchColumn(),
            'sueno' => (int) $conexion->query('SELECT COUNT(*) FROM sueno')->fetchColumn(),
            'antropometrico' => (int) $conexion->query('SELECT COUNT(*) FROM antropometrico')->fetchColumn(),
            'media_medas' => $conexion->query('SELECT AVG(medas_total) FROM calificacion')->fetchColumn(),
            'media_ipaq' => $conexion->query('SELECT AVG(ipaq_met_total) FROM calificacion')->fetchColumn(),
            'media_psqi' => $conexion->query('SELECT AVG(psqi_total) FROM calificacion')->fetchColumn(),
            'imc' => $conexion->query('SELECT imc_clasificacion, COUNT(*) total FROM calificacion WHERE imc_clasificacion IS NOT NULL GROUP BY imc_clasificacion ORDER BY total DESC')->fetchAll(),
        );
    }

    public function resultadosDeParticipante($codigoParticipante)
    {
        $participanteModelo = new ParticipanteModelo();
        $participante = $participanteModelo->obtenerPorCodigo($codigoParticipante);
        if (!$participante) {
            return null;
        }

        $cuestionarioModelo = new CuestionarioModelo();
        return array(
            'participante' => $participante,
            'actividad' => $cuestionarioModelo->obtenerDatos('actividad', $codigoParticipante),
            'alimentacion' => $cuestionarioModelo->obtenerDatos('alimentacion', $codigoParticipante),
            'sueno' => $cuestionarioModelo->obtenerDatos('sueno', $codigoParticipante),
            'antropometrico' => $cuestionarioModelo->obtenerDatos('antropometrico', $codigoParticipante),
            'calificacion' => self::obtenerCalificacion($codigoParticipante),
        );
    }

    public function tablaAdmin()
    {
        $sql = 'SELECT p.cod_participante, p.centro_educativo, p.familia_profesional, p.edad, p.sexo,
                       c.medas_total, c.medas_nivel, c.ipaq_met_total, c.ipaq_nivel, c.psqi_total,
                       c.imc, c.imc_clasificacion, c.icc, c.riesgo_icc, c.ica, c.riesgo_ica
                FROM participante p
                LEFT JOIN calificacion c ON p.cod_participante = c.cod_participante
                ORDER BY p.cod_participante';
        return Conectar::conexion()->query($sql)->fetchAll();
    }
}
