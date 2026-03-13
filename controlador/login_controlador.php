<?php
// Controlador para iniciar y cerrar sesión.

class LoginControlador extends Controlador
{
    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombreUsuario = isset($_POST['username']) ? trim($_POST['username']) : '';
            $password = isset($_POST['password']) ? trim($_POST['password']) : '';

            $loginModelo = new LoginModelo();
            $usuario = $loginModelo->comprobarLogin($nombreUsuario, $password);

            if ($usuario) {
                $_SESSION['usuario'] = $usuario;
                ponerMensaje('ok', 'Sesión iniciada correctamente.');
                redirigir(url('home', 'index'));
            }

            ponerMensaje('error', 'Usuario o contraseña incorrectos.');
        }

        $this->cargarVista('login/login_vista', array(), 'Login');
    }

    public function salir()
    {
        unset($_SESSION['usuario']);
        ponerMensaje('ok', 'Sesión cerrada.');
        redirigir(url('home', 'index'));
    }

    public function prohibido()
    {
        http_response_code(403);
        $this->cargarVista('login/prohibido_vista', array(), 'Acceso denegado');
    }
}
