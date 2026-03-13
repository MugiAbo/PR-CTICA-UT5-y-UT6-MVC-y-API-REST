<section class="tarjeta">
    <h2>Resumen</h2>
    
</section>

<section class="grid grid--3">
    <article class="tarjeta">
        <h3>Total participantes</h3>
        <p class="dato"><?= escapar($resumen['total_participantes']) ?></p>
    </article>
    <article class="tarjeta">
        <h3>Media MEDAS</h3>
        <p class="dato"><?= escapar(formatearNumero($resumen['media_medas'], 2)) ?></p>
    </article>
    <article class="tarjeta">
        <h3>Media PSQI</h3>
        <p class="dato"><?= escapar(formatearNumero($resumen['media_psqi'], 2)) ?></p>
    </article>
</section>

<section class="grid grid--4">
    <article class="tarjeta"><h3>Actividad</h3><p class="dato"><?= escapar($resumen['actividad']) ?></p></article>
    <article class="tarjeta"><h3>Alimentación</h3><p class="dato"><?= escapar($resumen['alimentacion']) ?></p></article>
    <article class="tarjeta"><h3>Sueño</h3><p class="dato"><?= escapar($resumen['sueno']) ?></p></article>
    <article class="tarjeta"><h3>Antropometría</h3><p class="dato"><?= escapar($resumen['antropometrico']) ?></p></article>
</section>

<section class="tarjeta">
    <h2>Distribución de IMC</h2>
    <table>
        <thead><tr><th>Clasificación</th><th>Total</th></tr></thead>
        <tbody>
        <?php foreach ($resumen['imc'] as $fila): ?>
            <tr>
                <td><?= escapar($fila['imc_clasificacion']) ?></td>
                <td><?= escapar($fila['total']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<section class="tarjeta">
    <h2>Cuentas de prueba</h2>
    <p><strong>Administrador:</strong> Marco / admin123</p>
    <p><strong>Administrador:</strong> Carlos / admin123</p>
    <p><strong>Participante:</strong> encuesta / encuesta123</p>
</section>
