<?php
// Modelo para consultar participantes.

class ParticipanteModelo
{
    public function obtenerPorCodigo($codigoParticipante)
    {
        $sentencia = Conectar::conexion()->prepare('SELECT * FROM participante WHERE cod_participante = :codigo');
        $sentencia->execute(array('codigo' => $codigoParticipante));
        $fila = $sentencia->fetch();
        return $fila ? $fila : null;
    }

    public function existe($codigoParticipante)
    {
        return $this->obtenerPorCodigo($codigoParticipante) !== null;
    }

    public function obtenerTodosLosCodigos()
    {
        return Conectar::conexion()->query('SELECT cod_participante FROM participante ORDER BY cod_participante')->fetchAll();
    }
}
