<div class="mx-auto" style="max-width:820px">
    <a href="<?= direccion('/administracion/noticias') ?>" class="btn btn-link px-0"><i class="bi bi-arrow-left"></i> Volver a noticias</a>
    <h1 class="mb-1"><i class="bi bi-pencil-square"></i> Editar noticia</h1>
    <p class="text-body-secondary mb-4">Publicada el <?= fecha($noticia['creado_en'], true) ?><?= $noticia['actualizado_en'] ? ' · última edición el ' . fecha($noticia['actualizado_en'], true) : '' ?></p>

    <form method="post" action="<?= direccion('/administracion/noticias/' . $noticia['id'] . '/editar') ?>" enctype="multipart/form-data" class="tarjeta">
        <?= campo_seguridad() ?>
        <?php require BASE_PATH . '/aplicacion/vistas/parciales/formulario_noticia.php'; ?>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-primary btn-lg"><i class="bi bi-check-lg"></i> Guardar cambios</button>
            <a href="<?= direccion('/noticias/' . $noticia['id']) ?>" class="btn btn-outline-primary btn-lg">Ver noticia</a>
        </div>
    </form>
</div>
