<section class="tarjeta tarjeta--pequena">
    <h2>Iniciar sesión</h2>
    <form method="post" action="<?= escapar(url('login', 'index')) ?>" class="formulario">
        <label>Usuario
            <input type="text" name="username" required>
        </label>
        <label>Contraseña
            <input type="password" name="password" required>
        </label>
        <button type="submit">Entrar</button>
    </form>
</section>
