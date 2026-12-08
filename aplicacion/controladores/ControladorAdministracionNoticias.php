<?php
/**
 * Administración de noticias: publicar (con imagen y/o video) y eliminar.
 */
class ControladorAdministracionNoticias
{
    private const TIPOS_IMAGEN = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    private const MAX_MB = 5;

    public function mostrar(): void
    {
        Vista::mostrar('administracion/noticias/listado', [
            'titulo'   => 'Noticias publicadas',
            'noticias' => Noticia::listar(100),
        ]);
    }

    public function nueva(): void
    {
        Vista::mostrar('administracion/noticias/nueva', ['titulo' => 'Publicar noticia']);
    }

    public function guardar(): void
    {
        $datos = [
            'titulo'    => trim($_POST['titulo'] ?? ''),
            'contenido' => trim($_POST['contenido'] ?? ''),
            'enlace_video' => trim($_POST['enlace_video'] ?? ''),
        ];
        guardar_formulario($datos);

        $errores = [];
        if (mb_strlen($datos['titulo']) < 5)    $errores[] = 'El título es muy corto.';
        if (mb_strlen($datos['contenido']) < 10) $errores[] = 'Escriba el contenido de la noticia.';
        if ($datos['enlace_video'] !== '' && !enlace_video_youtube($datos['enlace_video'])) {
            $errores[] = 'El enlace de video debe ser de YouTube (ej: https://youtu.be/...).';
        }

        $imagen = null;
        if (!empty($_FILES['imagen']['name'])) {
            [$imagen, $errorImagen] = $this->subirImagen($_FILES['imagen']);
            if ($errorImagen) $errores[] = $errorImagen;
        }

        if ($errores) {
            mensaje('error', implode(' ', $errores));
            redirigir('/administracion/noticias/nueva');
        }

        $id = Noticia::crear([
            'titulo'    => $datos['titulo'],
            'contenido' => $datos['contenido'],
            'imagen'    => $imagen,
            'enlace_video' => $datos['enlace_video'] ?: null,
            'autor_id'  => Sesion::idUsuario(),
        ]);
        limpiar_formulario();
        mensaje('exito', 'La noticia fue publicada.');
        redirigir("/noticias/$id");
    }

    public function eliminar(int $id): void
    {
        Noticia::eliminar($id);
        mensaje('exito', 'La noticia fue eliminada.');
        redirigir('/administracion/noticias');
    }

    /** Valida y guarda la imagen con un nombre aleatorio. Devuelve [archivo, error]. */
    private function subirImagen(array $archivo): array
    {
        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            return [null, 'No se pudo subir la imagen. Intente con otra.'];
        }
        if ($archivo['size'] > self::MAX_MB * 1024 * 1024) {
            return [null, 'La imagen pesa más de ' . self::MAX_MB . ' MB.'];
        }
        $tipo = (new finfo(FILEINFO_MIME_TYPE))->file($archivo['tmp_name']);
        if (!isset(self::TIPOS_IMAGEN[$tipo])) {
            return [null, 'La imagen debe ser JPG, PNG o WEBP.'];
        }

        $nombre = date('Ymd') . '_' . bin2hex(random_bytes(8)) . '.' . self::TIPOS_IMAGEN[$tipo];
        $destino = BASE_PATH . '/publico/subidas/noticias/' . $nombre;
        if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
            return [null, 'No se pudo guardar la imagen en el servidor.'];
        }
        return [$nombre, null];
    }
}
