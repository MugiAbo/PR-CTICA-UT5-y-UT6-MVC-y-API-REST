<?php
// Modelo para gestionar usuarios y roles.

class UsuarioModelo
{
    public static function arreglarUsuariosDemo()
    {
        $conexion = Conectar::conexion();

        try {
            $conexion->exec('ALTER TABLE usuario MODIFY password VARCHAR(255) NOT NULL');
        } catch (Throwable $e) {
            // Si ya estaba modificado, no hacemos nada.
        }

        $consulta = $conexion->query('SELECT id_user, username, password FROM usuario');
        $usuarios = $consulta->fetchAll();

        $hayPasswordsCortadas = false;
        foreach ($usuarios as $usuario) {
            if (strlen((string) $usuario['password']) < 55) {
                $hayPasswordsCortadas = true;
                break;
            }
        }

        if (!$hayPasswordsCortadas) {
            return;
        }

        $claves = array(
            'Marco' => 'admin123',
            'Carlos' => 'admin123',
            'encuesta' => 'encuesta123',
        );

        $sql = 'UPDATE usuario SET password = :password WHERE username = :username';
        $sentencia = $conexion->prepare($sql);

        foreach ($claves as $nombreUsuario => $password) {
            $sentencia->execute(array(
                'username' => $nombreUsuario,
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ));
        }
    }

    public function obtenerTodos()
    {
        $sql = 'SELECT u.id_user, u.username, r.id_rol, r.rolname
                FROM usuario u
                JOIN user_rol ur ON u.id_user = ur.id_user
                JOIN rol r ON ur.id_rol = r.id_rol
                ORDER BY u.id_user';
        return Conectar::conexion()->query($sql)->fetchAll();
    }

    public function obtenerPorId($idUsuario)
    {
        $sql = 'SELECT u.id_user, u.username, r.id_rol, r.rolname
                FROM usuario u
                JOIN user_rol ur ON u.id_user = ur.id_user
                JOIN rol r ON ur.id_rol = r.id_rol
                WHERE u.id_user = :id';
        $sentencia = Conectar::conexion()->prepare($sql);
        $sentencia->execute(array('id' => $idUsuario));
        $fila = $sentencia->fetch();
        return $fila ? $fila : null;
    }

    public function obtenerRoles()
    {
        return Conectar::conexion()->query('SELECT id_rol, rolname FROM rol ORDER BY id_rol')->fetchAll();
    }

    public function crear($nombreUsuario, $password, $idRol)
    {
        $conexion = Conectar::conexion();
        $conexion->beginTransaction();

        try {
            $sentencia = $conexion->prepare('INSERT INTO usuario (username, password) VALUES (:username, :password)');
            $sentencia->execute(array(
                'username' => $nombreUsuario,
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ));

            $idUsuario = (int) $conexion->lastInsertId();
            $sentenciaRol = $conexion->prepare('INSERT INTO user_rol (id_user, id_rol) VALUES (:id_user, :id_rol)');
            $sentenciaRol->execute(array('id_user' => $idUsuario, 'id_rol' => $idRol));

            $conexion->commit();
        } catch (Throwable $e) {
            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }
            throw $e;
        }
    }

    public function actualizar($idUsuario, $nombreUsuario, $password, $idRol)
    {
        $conexion = Conectar::conexion();
        $conexion->beginTransaction();

        try {
            if ($password !== null && $password !== '') {
                $sql = 'UPDATE usuario SET username = :username, password = :password WHERE id_user = :id';
                $parametros = array(
                    'id' => $idUsuario,
                    'username' => $nombreUsuario,
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                );
            } else {
                $sql = 'UPDATE usuario SET username = :username WHERE id_user = :id';
                $parametros = array(
                    'id' => $idUsuario,
                    'username' => $nombreUsuario,
                );
            }

            $sentencia = $conexion->prepare($sql);
            $sentencia->execute($parametros);

            $sentenciaRol = $conexion->prepare('UPDATE user_rol SET id_rol = :id_rol WHERE id_user = :id_user');
            $sentenciaRol->execute(array('id_rol' => $idRol, 'id_user' => $idUsuario));

            $conexion->commit();
        } catch (Throwable $e) {
            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }
            throw $e;
        }
    }

    public function borrar($idUsuario)
    {
        $conexion = Conectar::conexion();
        $conexion->beginTransaction();

        try {
            $conexion->prepare('DELETE FROM user_rol WHERE id_user = :id')->execute(array('id' => $idUsuario));
            $conexion->prepare('DELETE FROM usuario WHERE id_user = :id')->execute(array('id' => $idUsuario));
            $conexion->commit();
        } catch (Throwable $e) {
            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }
            throw $e;
        }
    }
}
