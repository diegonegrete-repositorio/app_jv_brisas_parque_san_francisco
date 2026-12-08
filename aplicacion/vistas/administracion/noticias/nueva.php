<div class="mx-auto" style="max-width:820px">
    <a href="<?= direccion('/administracion/noticias') ?>" class="btn btn-link px-0"><i class="bi bi-arrow-left"></i> Volver a noticias</a>
    <h1 class="mb-4"><i class="bi bi-megaphone"></i> Publicar noticia</h1>

    <form method="post" action="<?= direccion('/administracion/noticias/nueva') ?>" enctype="multipart/form-data" class="tarjeta">
        <?= campo_seguridad() ?>
        <div class="mb-3">
            <label for="titulo" class="form-label">Título *</label>
            <input type="text" class="form-control" id="titulo" name="titulo" value="<?= valor_anterior('titulo') ?>" maxlength="180" required autofocus>
        </div>
        <div class="mb-3">
            <label for="contenido" class="form-label">Contenido *</label>
            <textarea class="form-control" id="contenido" name="contenido" rows="8" required><?= valor_anterior('contenido') ?></textarea>
        </div>
        <div class="mb-3">
            <label for="imagen" class="form-label"><i class="bi bi-image"></i> Imagen (opcional)</label>
            <input type="file" class="form-control" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp">
            <div class="form-text">JPG, PNG o WEBP de hasta 5 MB.</div>
            <img id="vista-previa" class="img-fluid rounded-4 mt-3 d-none" alt="Vista previa de la imagen">
        </div>
        <div class="mb-4">
            <label for="enlace_video" class="form-label"><i class="bi bi-youtube"></i> Video de YouTube (opcional)</label>
            <input type="url" class="form-control" id="enlace_video" name="enlace_video" value="<?= valor_anterior('enlace_video') ?>" placeholder="https://youtu.be/...">
            <div class="form-text">Suba el video a YouTube (puede ser "no listado") y pegue aquí el enlace.</div>
        </div>
        <button class="btn btn-primary btn-lg"><i class="bi bi-send"></i> Publicar</button>
    </form>
</div>
