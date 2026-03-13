<section class="tarjeta tarjeta--pequena">
    <h2><?= $modo === 'crear' ? 'Crear usuario' : 'Editar usuario' ?></h2>

    <?php if (!empty($errores)): ?>
        <div class="mensaje mensaje--error">
            <ul>
                <?php foreach ($errores as $error): ?>
                    <li><?= escapar($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= escapar($modo === 'crear' ? url('usuarios', 'guardar') : url('usuarios', 'actualizar')) ?>" class="formulario">
        <?php if ($modo === 'editar'): ?>
            <input type="hidden" name="id_user" value="<?= escapar($usuario['id_user']) ?>">
        <?php endif; ?>

        <label>Usuario
            <input type="text" name="username" required value="<?= escapar($usuario['username'] ?? '') ?>">
        </label>

        <label>Contraseña <?= $modo === 'editar' ? '(déjala vacía para no cambiarla)' : '' ?>
            <input type="password" name="password" <?= $modo === 'crear' ? 'required' : '' ?>>
        </label>

        <label>Rol
            <select name="id_rol" required>
                <?php foreach ($roles as $rol): ?>
                    <option value="<?= escapar($rol['id_rol']) ?>" <?= (string) ($usuario['id_rol'] ?? '') === (string) $rol['id_rol'] ? 'selected' : '' ?>><?= escapar($rol['rolname']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <div class="acciones">
            <button type="submit">Guardar</button>
            <a class="boton boton--secundario" href="<?= escapar(url('usuarios', 'listar')) ?>">Cancelar</a>
        </div>
    </form>
</section>
