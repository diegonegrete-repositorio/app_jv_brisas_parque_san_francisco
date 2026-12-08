<div class="mx-auto" style="max-width:820px">
    <a href="<?= direccion('/administracion/noticias') ?>" class="btn btn-link px-0"><i class="bi bi-arrow-left"></i> Volver a noticias</a>
    <h1 class="mb-4"><i class="bi bi-megaphone"></i> Publicar noticia</h1>

    <form method="post" action="<?= direccion('/administracion/noticias/nueva') ?>" enctype="multipart/form-data" class="tarjeta">
        <?= campo_seguridad() ?>
        <?php require BASE_PATH . '/aplicacion/vistas/parciales/formulario_noticia.php'; ?>
        <button class="btn btn-primary btn-lg"><i class="bi bi-send"></i> Publicar</button>
    </form>
</div>
