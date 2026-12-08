<?php
/**
 * Administración de noticias:
 *  - Publicar una noticia con imagen, video de YouTube o video subido
 *  - Editarla después de publicada
 *  - Fijarla arriba de todo (para avisos importantes)
 *  - Avisar por correo a los socios
 *  - Eliminarla
 */
class ControladorAdministracionNoticias
{
    private const TIPOS_IMAGEN = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    private const TIPOS_VIDEO  = ['video/mp4' => 'mp4', 'video/webm' => 'webm'];
    private const MAXIMO_MB_IMAGEN = 5;
    private const MAXIMO_MB_VIDEO  = 20;
    private const POR_PAGINA = 20;

    public function mostrar(): void
    {
        $pagina = max(1, (int) ($_GET['pagina'] ?? 1));
        $total  = Noticia::contar();
        $noticias = Noticia::listar(self::POR_PAGINA, ($pagina - 1) * self::POR_PAGINA);

        // Detalle de reacciones de cada noticia (cuántos 👍, ❤️ y 👏)
        foreach ($noticias as &$noticia) {
            $noticia['reacciones'] = Noticia::conteoReacciones((int) $noticia['id']);
        }
        unset($noticia);

        Vista::mostrar('administracion/noticias/listado', [
            'titulo'   => 'Noticias publicadas',
            'noticias' => $noticias,
            'pagina'   => $pagina,
            'paginas'  => max(1, (int) ceil($total / self::POR_PAGINA)),
            'total'    => $total,
        ]);
    }

    public function nueva(): void
    {
        Vista::mostrar('administracion/noticias/nueva', [
            'titulo'          => 'Publicar noticia',
            'sociosConCorreo' => count(Socio::activosConCorreo()),
        ]);
    }

    public function guardar(): void
    {
        $datos = $this->datosDelFormulario();
        guardar_formulario($datos);

        $errores = $this->validar($datos);
        [$imagen, $video] = $this->subirArchivos($errores);

        if ($errores) {
            // Si algo falló, no se dejan archivos sueltos en el servidor
            Noticia::borrarArchivo($imagen);
            Noticia::borrarArchivo($video);
            mensaje('error', implode(' ', $errores));
            redirigir('/administracion/noticias/nueva');
        }

        $id = Noticia::crear([
            'titulo'        => $datos['titulo'],
            'contenido'     => $datos['contenido'],
            'imagen'        => $imagen,
            'enlace_video'  => $datos['enlace_video'] ?: null,
            'video_archivo' => $video,
            'fijada'        => $datos['fijada'],
            'autor_id'      => Sesion::idUsuario(),
        ]);
        limpiar_formulario();

        $texto = 'La noticia fue publicada.';
        if (!empty($_POST['avisar'])) {
            $texto .= ' ' . $this->avisarPorCorreo($id);
        }
        mensaje('exito', $texto);
        redirigir("/noticias/$id");
    }

    public function editar(int $id): void
    {
        $noticia = $this->buscarOVolver($id);
        Vista::mostrar('administracion/noticias/editar', [
            'titulo'          => 'Editar noticia',
            'noticia'         => $noticia,
            'sociosConCorreo' => count(Socio::activosConCorreo()),
        ]);
    }

    public function actualizar(int $id): void
    {
        $noticia = $this->buscarOVolver($id);
        $datos   = $this->datosDelFormulario();
        guardar_formulario($datos);

        $errores = $this->validar($datos);
        [$imagenNueva, $videoNuevo] = $this->subirArchivos($errores);

        if ($errores) {
            Noticia::borrarArchivo($imagenNueva);
            Noticia::borrarArchivo($videoNuevo);
            mensaje('error', implode(' ', $errores));
            redirigir("/administracion/noticias/$id/editar");
        }

        // Imagen: se reemplaza si subió otra, o se quita si marcó "Quitar"
        $imagen = $noticia['imagen'];
        if ($imagenNueva || !empty($_POST['quitar_imagen'])) {
            Noticia::borrarArchivo($imagen);
            $imagen = $imagenNueva;
        }
        // Video subido: igual que la imagen
        $video = $noticia['video_archivo'];
        if ($videoNuevo || !empty($_POST['quitar_video'])) {
            Noticia::borrarArchivo($video);
            $video = $videoNuevo;
        }

        Noticia::actualizar($id, [
            'titulo'        => $datos['titulo'],
            'contenido'     => $datos['contenido'],
            'imagen'        => $imagen,
            'enlace_video'  => $datos['enlace_video'] ?: null,
            'video_archivo' => $video,
            'fijada'        => $datos['fijada'],
        ]);
        limpiar_formulario();

        $texto = 'Los cambios se guardaron.';
        if (!empty($_POST['avisar'])) {
            $texto .= ' ' . $this->avisarPorCorreo($id);
        }
        mensaje('exito', $texto);
        redirigir("/noticias/$id");
    }

    /** Fija o suelta una noticia desde la lista. */
    public function fijar(int $id): void
    {
        $noticia = $this->buscarOVolver($id);
        $fijada  = Noticia::cambiarFijada($id);
        mensaje('exito', $fijada
            ? '«' . $noticia['titulo'] . '» quedó fijada arriba de todo.'
            : '«' . $noticia['titulo'] . '» ya no está fijada.');
        redirigir('/administracion/noticias');
    }

    public function eliminar(int $id): void
    {
        Noticia::eliminar($id);
        mensaje('exito', 'La noticia fue eliminada.');
        redirigir('/administracion/noticias');
    }

    /* ---------------- Funciones de apoyo ---------------- */

    private function buscarOVolver(int $id): array
    {
        $noticia = Noticia::buscar($id);
        if (!$noticia) {
            mensaje('error', 'No encontramos esa noticia.');
            redirigir('/administracion/noticias');
        }
        return $noticia;
    }

    private function datosDelFormulario(): array
    {
        return [
            'titulo'       => trim($_POST['titulo'] ?? ''),
            'contenido'    => trim($_POST['contenido'] ?? ''),
            'enlace_video' => trim($_POST['enlace_video'] ?? ''),
            'fijada'       => empty($_POST['fijada']) ? 0 : 1,
        ];
    }

    private function validar(array $datos): array
    {
        $errores = [];
        if (mb_strlen($datos['titulo']) < 5)      $errores[] = 'El título es muy corto.';
        if (mb_strlen($datos['titulo']) > 180)    $errores[] = 'El título puede tener como máximo 180 letras.';
        if (mb_strlen($datos['contenido']) < 10)  $errores[] = 'Escriba el contenido de la noticia.';
        if ($datos['enlace_video'] !== '' && !enlace_video_youtube($datos['enlace_video'])) {
            $errores[] = 'El enlace de video debe ser de YouTube (ej: https://youtu.be/...).';
        }
        return $errores;
    }

    /**
     * Sube la imagen y el video, si se eligieron.
     * Los errores se agregan a $errores. Devuelve [imagen, video] (o null).
     */
    private function subirArchivos(array &$errores): array
    {
        $imagen = null;
        $video  = null;
        if (!empty($_FILES['imagen']['name'])) {
            [$imagen, $error] = $this->subirArchivo($_FILES['imagen'], self::TIPOS_IMAGEN, self::MAXIMO_MB_IMAGEN, 'La imagen debe ser JPG, PNG o WEBP.');
            if ($error) $errores[] = $error;
        }
        if (!empty($_FILES['video']['name'])) {
            [$video, $error] = $this->subirArchivo($_FILES['video'], self::TIPOS_VIDEO, self::MAXIMO_MB_VIDEO, 'El video debe ser MP4 o WEBM.');
            if ($error) $errores[] = $error;
        }
        return [$imagen, $video];
    }

    /**
     * Valida el tipo real del archivo (no solo su nombre) y lo guarda
     * con un nombre al azar. Devuelve [archivo, error].
     */
    private function subirArchivo(array $archivo, array $tiposPermitidos, int $maximoMb, string $errorTipo): array
    {
        if (in_array($archivo['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $archivo['size'] > $maximoMb * 1024 * 1024) {
            return [null, "El archivo «{$archivo['name']}» pesa más de $maximoMb MB."];
        }
        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            return [null, "No se pudo subir «{$archivo['name']}». Intente de nuevo."];
        }
        $tipo = (new finfo(FILEINFO_MIME_TYPE))->file($archivo['tmp_name']);
        if (!isset($tiposPermitidos[$tipo])) {
            return [null, $errorTipo];
        }

        $nombre  = date('Ymd') . '_' . bin2hex(random_bytes(8)) . '.' . $tiposPermitidos[$tipo];
        $destino = BASE_PATH . '/publico/subidas/noticias/' . $nombre;
        if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
            return [null, 'No se pudo guardar el archivo en el servidor.'];
        }
        return [$nombre, null];
    }

    /**
     * Sistema: envía un correo a cada socio activo con correo, avisando de la noticia.
     * Devuelve el texto para el mensaje de confirmación.
     */
    private function avisarPorCorreo(int $id): string
    {
        $noticia = Noticia::buscar($id);
        $socios  = Socio::activosConCorreo();
        set_time_limit(0); // con muchos socios el envío puede tardar

        foreach ($socios as $socio) {
            Correo::enviar($socio['correo'], 'Nueva noticia: ' . $noticia['titulo'], 'noticia_nueva', [
                'nombre'  => $socio['nombre'],
                'noticia' => $noticia,
                'enlace'  => direccion('/noticias/' . $id),
            ]);
        }
        Noticia::marcarAvisada($id);
        return 'Se avisó por correo a ' . count($socios) . ' socio(s).';
    }
}
