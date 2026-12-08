<div class="mx-auto" style="max-width:720px">
    <a href="<?= direccion('/administracion/socios') ?>" class="btn btn-link px-0"><i class="bi bi-arrow-left"></i> Volver a socios</a>
    <h1 class="mb-4"><i class="bi bi-person-plus"></i> Ingresar socio</h1>

    <form method="post" action="<?= direccion('/administracion/socios/nuevo') ?>" class="tarjeta">
        <?= campo_seguridad() ?>
        <?php require BASE_PATH . '/aplicacion/vistas/parciales/formulario_socio.php'; ?>
        <button class="btn btn-primary btn-lg"><i class="bi bi-check-lg"></i> Guardar socio</button>
    </form>
</div>
