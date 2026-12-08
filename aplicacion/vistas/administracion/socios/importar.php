<div class="mx-auto" style="max-width:820px">
    <a href="<?= direccion('/administracion/socios') ?>" class="btn btn-link px-0"><i class="bi bi-arrow-left"></i> Volver a socios</a>
    <h1 class="mb-4"><i class="bi bi-file-earmark-spreadsheet"></i> Importar socios desde Excel</h1>

    <?php if (isset($creados)): ?>
        <div class="alert alert-success alerta-grande">
            <i class="bi bi-check-circle-fill"></i> Se ingresaron <strong><?= $creados ?></strong> socios.
            Los que tienen correo recibirán un enlace para crear su clave (válido 7 días).
            A quienes no tienen correo, genere una clave con el botón <strong>"Clave"</strong> en la lista de socios.
        </div>
        <?php if ($omitidos): ?>
            <div class="alert alert-warning">
                <strong><?= count($omitidos) ?> filas no se importaron:</strong>
                <ul class="mb-0 mt-2"><?php foreach ($omitidos as $omitido): ?><li><?= escapar($omitido) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="tarjeta mb-4">
        <h2 class="h4">Cómo preparar el archivo</h2>
        <ol class="fs-6">
            <li>Descargue la <a href="<?= direccion('/administracion/socios/plantilla') ?>">plantilla de ejemplo</a> y ábrala en Excel.</li>
            <li>Copie los datos de su lista en este orden de columnas: <strong>RUT · Nombre · Correo · Teléfono · Dirección</strong>.</li>
            <li>En Excel: <em>Archivo → Guardar como → "CSV UTF-8 (delimitado por comas)"</em>.</li>
            <li>Suba ese archivo aquí abajo.</li>
        </ol>
        <p class="mb-0 form-text">Los RUT que ya existen o que no son válidos se omiten y se informan al final.</p>
    </div>

    <form method="post" action="<?= direccion('/administracion/socios/importar') ?>" enctype="multipart/form-data" class="tarjeta">
        <?= campo_seguridad() ?>
        <label for="archivo" class="form-label">Archivo CSV</label>
        <input type="file" class="form-control mb-3" id="archivo" name="archivo" accept=".csv,text/csv" required>
        <button class="btn btn-primary btn-lg"><i class="bi bi-upload"></i> Importar socios</button>
    </form>
</div>
