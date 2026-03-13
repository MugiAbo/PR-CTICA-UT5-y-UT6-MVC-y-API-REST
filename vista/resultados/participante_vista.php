<section class="tarjeta tarjeta--pequena">
    <h2>Consultar resultados de un participante</h2>
    <form method="get" action="index.php" class="formulario formulario--inline">
        <input type="hidden" name="controller" value="resultados">
        <input type="hidden" name="action" value="participante">
        <label>Código del participante
            <input type="number" name="codigo" min="1" required value="<?= $codigoParticipante > 0 ? escapar($codigoParticipante) : '' ?>">
        </label>
        <button type="submit">Ver</button>
    </form>
</section>

<?php if ($datos): ?>
    <section class="tarjeta">
        <h2>Participante <?= escapar($datos['participante']['cod_participante']) ?></h2>
        <p><strong>Centro:</strong> <?= escapar($datos['participante']['centro_educativo']) ?></p>
        <p><strong>Familia profesional:</strong> <?= escapar($datos['participante']['familia_profesional']) ?></p>
        <p><strong>Sexo:</strong> <?= escapar($datos['participante']['sexo']) ?></p>
    </section>

    <section class="tarjeta">
        <h2>Resumen de calificaciones</h2>
        <?php if ($datos['calificacion']): ?>
            <table>
                <tbody>
                <tr><th>MEDAS total</th><td><?= escapar($datos['calificacion']['medas_total'] ?? '-') ?></td></tr>
                <tr><th>Nivel MEDAS</th><td><?= escapar($datos['calificacion']['medas_nivel'] ?? '-') ?></td></tr>
                <tr><th>IPAQ total MET</th><td><?= escapar($datos['calificacion']['ipaq_met_total'] ?? '-') ?></td></tr>
                <tr><th>Nivel IPAQ</th><td><?= escapar($datos['calificacion']['ipaq_nivel'] ?? '-') ?></td></tr>
                <tr><th>PSQI total</th><td><?= escapar($datos['calificacion']['psqi_total'] ?? '-') ?></td></tr>
                <tr><th>IMC</th><td><?= escapar($datos['calificacion']['imc'] ?? '-') ?></td></tr>
                <tr><th>Clasificación IMC</th><td><?= escapar($datos['calificacion']['imc_clasificacion'] ?? '-') ?></td></tr>
                <tr><th>ICC</th><td><?= escapar($datos['calificacion']['icc'] ?? '-') ?></td></tr>
                <tr><th>Riesgo ICC</th><td><?= escapar($datos['calificacion']['riesgo_icc'] ?? '-') ?></td></tr>
                <tr><th>ICA</th><td><?= escapar($datos['calificacion']['ica'] ?? '-') ?></td></tr>
                <tr><th>Riesgo ICA</th><td><?= escapar($datos['calificacion']['riesgo_ica'] ?? '-') ?></td></tr>
                </tbody>
            </table>
        <?php else: ?>
            <p>No hay calificaciones calculadas.</p>
        <?php endif; ?>
    </section>

    <section class="grid grid--2">
        <?php $bloques = array('actividad' => 'Actividad', 'alimentacion' => 'Alimentación', 'sueno' => 'Sueño', 'antropometrico' => 'Antropometría'); ?>
        <?php foreach ($bloques as $clave => $tituloBloque): ?>
            <article class="tarjeta">
                <h3><?= escapar($tituloBloque) ?></h3>
                <?php if ($datos[$clave]): ?>
                    <table>
                        <tbody>
                        <?php foreach ($datos[$clave] as $campo => $valor): ?>
                            <tr>
                                <th><?= escapar($campo) ?></th>
                                <td><?= escapar($valor) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>Pendiente.</p>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
