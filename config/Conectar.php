<?php
// Clase de conexión compartida usando PDO.

class Conectar
{
    private static $conexion = null;

    public static function conexion()
    {
        if (self::$conexion instanceof PDO) {
            return self::$conexion;
        }

        try {
            self::$conexion = new PDO(
                'mysql:host=' . SERVIDOR_BD . ';dbname=' . NOMBRE_BD . ';charset=utf8mb4',
                USUARIO_BD,
                CLAVE_BD
            );
            self::$conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            return self::$conexion;
        } catch (PDOException $e) {
            die('Error de conexión: ' . $e->getMessage());
        }
    }
}
