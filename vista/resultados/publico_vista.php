<section class="grid grid--3">
    <article class="tarjeta"><h3>Total participantes</h3><p class="dato"><?= escapar($resumen['total_participantes']) ?></p></article>
    <article class="tarjeta"><h3>Media MEDAS</h3><p class="dato"><?= escapar(formatearNumero($resumen['media_medas'], 2)) ?></p></article>
    <article class="tarjeta"><h3>Media IPAQ</h3><p class="dato"><?= escapar(formatearNumero($resumen['media_ipaq'], 2)) ?></p></article>
</section>

<section class="tarjeta">
    <h2>Formularios registrados</h2>
    <table>
        <thead><tr><th>Formulario</th><th>Total</th></tr></thead>
        <tbody>
        <tr><td>Actividad</td><td><?= escapar($resumen['actividad']) ?></td></tr>
        <tr><td>Alimentación</td><td><?= escapar($resumen['alimentacion']) ?></td></tr>
        <tr><td>Sueño</td><td><?= escapar($resumen['sueno']) ?></td></tr>
        <tr><td>Antropometría</td><td><?= escapar($resumen['antropometrico']) ?></td></tr>
        </tbody>
    </table>
</section>
