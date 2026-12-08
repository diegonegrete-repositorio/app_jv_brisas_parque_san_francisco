<?php
/**
 * Campos del formulario de noticia (se usa al publicar y al editar).
 * Recibe $noticia (null al publicar) y $sociosConCorreo.
 */
$noticia ??= null;
$fijadaAnterior = $_SESSION['_formulario']['fijada'] ?? ($noticia['fijada'] ?? 0);
?>
<div class="mb-3">
    <label for="titulo" class="form-label">Título *</label>
    <input type="text" class="form-control" id="titulo" name="titulo" value="<?= valor_anterior('titulo', $noticia['titulo'] ?? '') ?>" maxlength="180" required autofocus>
</div>
<div class="mb-3">
    <label for="contenido" class="form-label">Contenido *</label>
    <textarea class="form-control" id="contenido" name="contenido" rows="8" required><?= valor_anterior('contenido', $noticia['contenido'] ?? '') ?></textarea>
    <div class="form-text">Puede separar los párrafos con una línea en blanco.</div>
</div>

<fieldset class="mb-3">
    <legend class="form-label fs-6 fw-bold"><i class="bi bi-image"></i> Imagen (opcional)</legend>
    <?php if (!empty($noticia['imagen'])): ?>
        <div class="d-flex flex-wrap align-items-center gap-3 mb-2">
            <img src="<?= direccion('subidas/noticias/' . escapar($noticia['imagen'])) ?>" alt="Imagen actual" class="rounded-3" style="max-height:110px">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="quitar_imagen" name="quitar_imagen" value="1">
                <label class="form-check-label" for="quitar_imagen">Quitar la imagen actual</label>
            </div>
        </div>
        <label for="imagen" class="form-label fw-normal">Para cambiarla, elija otra:</label>
    <?php endif; ?>
    <input type="file" class="form-control" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp" aria-describedby="ayuda-imagen">
    <div class="form-text" id="ayuda-imagen">JPG, PNG o WEBP de hasta 5 MB.</div>
    <img id="vista-previa" class="img-fluid rounded-4 mt-3 d-none" alt="Vista previa de la imagen">
</fieldset>

<fieldset class="mb-3">
    <legend class="form-label fs-6 fw-bold"><i class="bi bi-camera-video"></i> Video (opcional)</legend>
    <label for="enlace_video" class="form-label fw-normal">Enlace de YouTube</label>
    <input type="url" class="form-control mb-2" id="enlace_video" name="enlace_video" value="<?= valor_anterior('enlace_video', $noticia['enlace_video'] ?? '') ?>" placeholder="https://youtu.be/...">
    <?php if (!empty($noticia['video_archivo'])): ?>
        <div class="d-flex flex-wrap align-items-center gap-3 my-2">
            <video src="<?= direccion('subidas/noticias/' . escapar($noticia['video_archivo'])) ?>" class="rounded-3 bg-dark" style="height:110px;width:196px" preload="metadata" muted controls></video>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="quitar_video" name="quitar_video" value="1">
                <label class="form-check-label" for="quitar_video">Quitar el video actual</label>
            </div>
        </div>
    <?php endif; ?>
    <label for="video" class="form-label fw-normal">o suba un video corto desde el computador o celular</label>
    <input type="file" class="form-control" id="video" name="video" accept="video/mp4,video/webm" aria-describedby="ayuda-video">
    <div class="form-text" id="ayuda-video">MP4 o WEBM de hasta 20 MB (un video de 1 a 2 minutos grabado con el celular). Para videos largos, use YouTube.</div>
</fieldset>

<div class="form-check form-switch fs-5 mb-2">
    <input class="form-check-input" type="checkbox" role="switch" id="fijada" name="fijada" value="1" <?= $fijadaAnterior ? 'checked' : '' ?>>
    <label class="form-check-label" for="fijada"><i class="bi bi-pin-angle"></i> Fijar arriba de todo <small class="text-body-secondary">(para avisos importantes)</small></label>
</div>
<div class="form-check form-switch fs-5 mb-4">
    <input class="form-check-input" type="checkbox" role="switch" id="avisar" name="avisar" value="1" <?= $noticia ? '' : 'checked' ?>>
    <label class="form-check-label" for="avisar"><i class="bi bi-envelope"></i> Avisar por correo a los socios
        <small class="text-body-secondary">(<?= (int) $sociosConCorreo ?> tienen correo<?= !empty($noticia['avisada_en']) ? '; ya se avisó el ' . fecha($noticia['avisada_en']) : '' ?>)</small></label>
</div>
