<?php
// Ajustes automáticos al arrancar.

class InstalacionModelo
{
    private static $hecho = false;

    public static function inicializar()
    {
        if (self::$hecho) {
            return;
        }

        self::$hecho = true;
        UsuarioModelo::arreglarUsuariosDemo();
        ResultadosModelo::reconstruirCalificaciones();
    }
}
