<?php
// Controlador CRUD sencillo de usuarios.

class UsuariosControlador extends Controlador
{
    public function listar()
    {
        exigirAdministrador();

        $usuarioModelo = new UsuarioModelo();
        $this->cargarVista('usuarios/listar_vista', array('usuarios' => $usuarioModelo->obtenerTodos()), 'Gestión de usuarios');
    }

    public function crear()
    {
        exigirAdministrador();

        $usuarioModelo = new UsuarioModelo();
        $this->cargarVista('usuarios/formulario_vista', array(
            'usuario' => null,
            'roles' => $usuarioModelo->obtenerRoles(),
            'errores' => array(),
            'modo' => 'crear',
        ), 'Crear usuario');
    }

    public function guardar()
    {
        exigirAdministrador();

        $nombreUsuario = isset($_POST['username']) ? trim($_POST['username']) : '';
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';
        $idRol = isset($_POST['id_rol']) ? (int) $_POST['id_rol'] : 0;
        $errores = array();

        if ($nombreUsuario === '') {
            $errores[] = 'El nombre de usuario es obligatorio.';
        }
        if ($password === '') {
            $errores[] = 'La contraseña es obligatoria.';
        }
        if (!in_array($idRol, array(1, 2), true)) {
            $errores[] = 'El rol no es válido.';
        }

        $usuarioModelo = new UsuarioModelo();
        if (!empty($errores)) {
            $this->cargarVista('usuarios/formulario_vista', array(
                'usuario' => array('username' => $nombreUsuario, 'id_rol' => $idRol),
                'roles' => $usuarioModelo->obtenerRoles(),
                'errores' => $errores,
                'modo' => 'crear',
            ), 'Crear usuario');
            return;
        }

        try {
            $usuarioModelo->crear($nombreUsuario, $password, $idRol);
            ponerMensaje('ok', 'Usuario creado correctamente.');
            redirigir(url('usuarios', 'listar'));
        } catch (Throwable $e) {
            $this->cargarVista('usuarios/formulario_vista', array(
                'usuario' => array('username' => $nombreUsuario, 'id_rol' => $idRol),
                'roles' => $usuarioModelo->obtenerRoles(),
                'errores' => array('No se pudo crear el usuario. Puede que el nombre ya exista.'),
                'modo' => 'crear',
            ), 'Crear usuario');
        }
    }

    public function editar()
    {
        exigirAdministrador();

        $idUsuario = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $usuarioModelo = new UsuarioModelo();
        $usuario = $usuarioModelo->obtenerPorId($idUsuario);

        if (!$usuario) {
            ponerMensaje('error', 'Usuario no encontrado.');
            redirigir(url('usuarios', 'listar'));
        }

        $this->cargarVista('usuarios/formulario_vista', array(
            'usuario' => $usuario,
            'roles' => $usuarioModelo->obtenerRoles(),
            'errores' => array(),
            'modo' => 'editar',
        ), 'Editar usuario');
    }

    public function actualizar()
    {
        exigirAdministrador();

        $idUsuario = isset($_POST['id_user']) ? (int) $_POST['id_user'] : 0;
        $nombreUsuario = isset($_POST['username']) ? trim($_POST['username']) : '';
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';
        $idRol = isset($_POST['id_rol']) ? (int) $_POST['id_rol'] : 0;
        $errores = array();

        if ($nombreUsuario === '') {
            $errores[] = 'El nombre de usuario es obligatorio.';
        }
        if (!in_array($idRol, array(1, 2), true)) {
            $errores[] = 'El rol no es válido.';
        }

        $usuarioModelo = new UsuarioModelo();
        if (!empty($errores)) {
            $this->cargarVista('usuarios/formulario_vista', array(
                'usuario' => array('id_user' => $idUsuario, 'username' => $nombreUsuario, 'id_rol' => $idRol),
                'roles' => $usuarioModelo->obtenerRoles(),
                'errores' => $errores,
                'modo' => 'editar',
            ), 'Editar usuario');
            return;
        }

        try {
            $usuarioModelo->actualizar($idUsuario, $nombreUsuario, $password === '' ? null : $password, $idRol);
            ponerMensaje('ok', 'Usuario actualizado correctamente.');
            redirigir(url('usuarios', 'listar'));
        } catch (Throwable $e) {
            $this->cargarVista('usuarios/formulario_vista', array(
                'usuario' => array('id_user' => $idUsuario, 'username' => $nombreUsuario, 'id_rol' => $idRol),
                'roles' => $usuarioModelo->obtenerRoles(),
                'errores' => array('No se pudo actualizar el usuario.'),
                'modo' => 'editar',
            ), 'Editar usuario');
        }
    }

    public function borrar()
    {
        exigirAdministrador();

        $idUsuario = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $usuario = usuarioActual();
        if ($usuario && (int) $usuario['id_user'] === $idUsuario) {
            ponerMensaje('error', 'No puedes borrar el usuario con el que has iniciado sesión.');
            redirigir(url('usuarios', 'listar'));
        }

        try {
            $usuarioModelo = new UsuarioModelo();
            $usuarioModelo->borrar($idUsuario);
            ponerMensaje('ok', 'Usuario eliminado correctamente.');
        } catch (Throwable $e) {
            ponerMensaje('error', 'No se pudo eliminar el usuario.');
        }

        redirigir(url('usuarios', 'listar'));
    }
}
