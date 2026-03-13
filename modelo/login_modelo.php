<?php
// Modelo para comprobar el login.

class LoginModelo
{
    public function buscarPorNombreUsuario($nombreUsuario)
    {
        $sql = 'SELECT u.id_user, u.username, u.password, r.rolname
                FROM usuario u
                JOIN user_rol ur ON u.id_user = ur.id_user
                JOIN rol r ON ur.id_rol = r.id_rol
                WHERE u.username = :username
                LIMIT 1';

        $sentencia = Conectar::conexion()->prepare($sql);
        $sentencia->execute(array('username' => $nombreUsuario));
        $fila = $sentencia->fetch();
        return $fila ? $fila : null;
    }

    public function comprobarLogin($nombreUsuario, $password)
    {
        $usuario = $this->buscarPorNombreUsuario($nombreUsuario);

        if (!$usuario) {
            return null;
        }

        if (!password_verify($password, $usuario['password'])) {
            return null;
        }

        unset($usuario['password']);
        $usuario['nombre_usuario'] = $usuario['username'];
        $usuario['nombre_rol'] = $usuario['rolname'];
        return $usuario;
    }
}
