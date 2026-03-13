<section class="tarjeta">
    <div class="encabezado-seccion">
        <h2>Gestión de usuarios</h2>
        <a class="boton" href="<?= escapar(url('usuarios', 'crear')) ?>">Nuevo usuario</a>
    </div>

    <table>
        <thead><tr><th>ID</th><th>Usuario</th><th>Rol</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php foreach ($usuarios as $usuario): ?>
            <tr>
                <td><?= escapar($usuario['id_user']) ?></td>
                <td><?= escapar($usuario['username']) ?></td>
                <td><?= escapar($usuario['rolname']) ?></td>
                <td>
                    <a href="<?= escapar(url('usuarios', 'editar', array('id' => $usuario['id_user']))) ?>">Editar</a> |
                    <a href="<?= escapar(url('usuarios', 'borrar', array('id' => $usuario['id_user']))) ?>" onclick="return confirm('¿Seguro que quieres borrar este usuario?');">Borrar</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
