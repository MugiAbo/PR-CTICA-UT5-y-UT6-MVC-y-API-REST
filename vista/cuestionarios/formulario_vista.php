<section class="tarjeta">
    <h2><?= escapar($definicion['titulo']) ?></h2>
    <p><strong>Participante:</strong> <?= escapar($participante['cod_participante']) ?> - <?= escapar($participante['centro_educativo']) ?></p>

    <?php if (!empty($errores)): ?>
        <div class="mensaje mensaje--error">
            <ul>
                <?php foreach ($errores as $error): ?>
                    <li><?= escapar($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= escapar(url('cuestionarios', 'guardar')) ?>" class="formulario">
        <input type="hidden" name="tipo" value="<?= escapar($tipo) ?>">
        <input type="hidden" name="codigo" value="<?= escapar($codigoParticipante) ?>">

        <?php foreach ($definicion['campos'] as $campo => $meta): ?>
            <?php $valor = isset($datosFormulario[$campo]) ? $datosFormulario[$campo] : ''; ?>
            <label>
                <?= escapar($meta['label']) ?>
                <?php if ($meta['tipo'] === 'textarea'): ?>
                    <textarea name="<?= escapar($campo) ?>" rows="3"><?= escapar($valor) ?></textarea>
                <?php elseif ($meta['tipo'] === 'bool'): ?>
                    <select name="<?= escapar($campo) ?>" required>
                        <option value="">Selecciona una opción</option>
                        <option value="1" <?= (string) $valor === '1' ? 'selected' : '' ?>>Sí / Cumple</option>
                        <option value="0" <?= (string) $valor === '0' ? 'selected' : '' ?>>No / No cumple</option>
                    </select>
                <?php elseif ($meta['tipo'] === 'scale'): ?>
                    <select name="<?= escapar($campo) ?>" required>
                        <option value="">Selecciona una puntuación</option>
                        <?php for ($i = 0; $i <= 3; $i++): ?>
                            <option value="<?= $i ?>" <?= (string) $valor === (string) $i ? 'selected' : '' ?>><?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                <?php else: ?>
                    <input type="<?= escapar($meta['tipo']) ?>" name="<?= escapar($campo) ?>" value="<?= escapar($valor) ?>"
                        <?= isset($meta['min']) ? 'min="' . escapar($meta['min']) . '"' : '' ?>
                        <?= isset($meta['max']) ? 'max="' . escapar($meta['max']) . '"' : '' ?>
                        <?= isset($meta['step']) ? 'step="' . escapar($meta['step']) . '"' : '' ?>
                        <?= !empty($meta['nullable']) ? '' : 'required' ?>>
                <?php endif; ?>
            </label>
        <?php endforeach; ?>

        <div class="acciones">
            <button type="submit">Guardar</button>
            <a class="boton boton--secundario" href="<?= escapar(url('cuestionarios', 'selector', array('codigo' => $codigoParticipante))) ?>">Volver</a>
        </div>
    </form>
</section>
