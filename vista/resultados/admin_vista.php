<section class="tarjeta">
    <h2>Análisis completo</h2>
</section>

<section class="tarjeta tabla-scroll">
    <table>
        <thead>
        <tr>
            <th>Código</th><th>Centro</th><th>Familia</th><th>Edad</th><th>Sexo</th><th>MEDAS</th><th>Nivel MEDAS</th><th>IPAQ</th><th>Nivel IPAQ</th><th>PSQI</th><th>IMC</th><th>Clasificación</th><th>ICC</th><th>Riesgo ICC</th><th>ICA</th><th>Riesgo ICA</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($filas as $fila): ?>
            <tr>
                <td><?= escapar($fila['cod_participante']) ?></td>
                <td><?= escapar($fila['centro_educativo']) ?></td>
                <td><?= escapar($fila['familia_profesional']) ?></td>
                <td><?= escapar($fila['edad']) ?></td>
                <td><?= escapar($fila['sexo']) ?></td>
                <td><?= escapar($fila['medas_total'] ?? '-') ?></td>
                <td><?= escapar($fila['medas_nivel'] ?? '-') ?></td>
                <td><?= escapar($fila['ipaq_met_total'] ?? '-') ?></td>
                <td><?= escapar($fila['ipaq_nivel'] ?? '-') ?></td>
                <td><?= escapar($fila['psqi_total'] ?? '-') ?></td>
                <td><?= escapar($fila['imc'] ?? '-') ?></td>
                <td><?= escapar($fila['imc_clasificacion'] ?? '-') ?></td>
                <td><?= escapar($fila['icc'] ?? '-') ?></td>
                <td><?= escapar($fila['riesgo_icc'] ?? '-') ?></td>
                <td><?= escapar($fila['ica'] ?? '-') ?></td>
                <td><?= escapar($fila['riesgo_ica'] ?? '-') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
