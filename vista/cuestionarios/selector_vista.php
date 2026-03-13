<section class="tarjeta tarjeta--pequena">
    <h2>Seleccionar participante</h2>
    <form method="get" action="index.php" class="formulario formulario--inline">
        <input type="hidden" name="controller" value="cuestionarios">
        <input type="hidden" name="action" value="selector">
        <label>Código del participante
            <input type="number" name="codigo" min="1" required value="<?= $codigoParticipante > 0 ? escapar($codigoParticipante) : '' ?>">
        </label>
        <button type="submit">Buscar</button>
    </form>
</section>

<?php if ($participante): ?>
    <section class="tarjeta">
        <h2>Participante <?= escapar($participante['cod_participante']) ?></h2>
        <p><strong>Centro:</strong> <?= escapar($participante['centro_educativo']) ?></p>
        <p><strong>Familia profesional:</strong> <?= escapar($participante['familia_profesional']) ?></p>
        <p><strong>Edad:</strong> <?= escapar($participante['edad']) ?></p>
        <p><strong>Sexo:</strong> <?= escapar($participante['sexo']) ?></p>
    </section>

    <section class="grid grid--2">
        <?php foreach ($definiciones as $tipo => $definicion): ?>
            <article class="tarjeta">
                <h3><?= escapar($definicion['titulo']) ?></h3>
                <p>Estado: <strong><?= !empty($estados[$tipo]) ? 'Completado' : 'Pendiente' ?></strong></p>
                <p><a class="boton" href="<?= escapar(url('cuestionarios', 'formulario', array('tipo' => $tipo, 'codigo' => $participante['cod_participante']))) ?>">Abrir formulario</a></p>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
