<div class="mx-auto" style="max-width:720px">
    <a href="<?= direccion('/administracion/socios/' . $socio['id']) ?>" class="btn btn-link px-0"><i class="bi bi-arrow-left"></i> Volver a la ficha</a>
    <h1 class="mb-4"><i class="bi bi-pencil-square"></i> Editar socio</h1>

    <form method="post" action="<?= direccion('/administracion/socios/' . $socio['id'] . '/editar') ?>" class="tarjeta">
        <?= campo_seguridad() ?>
        <?php require BASE_PATH . '/aplicacion/vistas/parciales/formulario_socio.php'; ?>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-primary btn-lg"><i class="bi bi-check-lg"></i> Guardar cambios</button>
            <a href="<?= direccion('/administracion/socios/' . $socio['id']) ?>" class="btn btn-outline-secondary btn-lg">Cancelar</a>
        </div>
    </form>
</div>
