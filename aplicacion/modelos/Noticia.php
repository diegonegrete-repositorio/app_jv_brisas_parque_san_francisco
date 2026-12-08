<?php
/**
 * Noticias de la junta y reacciones de los socios.
 */
class Noticia
{
    public const REACCIONES = [
        'me_gusta'   => ['emoji' => '👍', 'texto' => 'Me gusta'],
        'me_encanta' => ['emoji' => '❤️', 'texto' => 'Me encanta'],
        'aplauso'    => ['emoji' => '👏', 'texto' => 'Aplauso'],
    ];

    /**
     * Noticias publicadas: primero las fijadas y luego de la más nueva a la más antigua.
     * Incluye el total de reacciones de cada una.
     */
    public static function listar(int $limite = 20, int $desde = 0): array
    {
        $limite = max(1, $limite);
        $desde  = max(0, $desde);
        return BaseDatos::filas(
            "SELECT noticias.*, socios.nombre AS autor,
                    (SELECT COUNT(*) FROM reacciones WHERE reacciones.noticia_id = noticias.id) AS total_reacciones
               FROM noticias LEFT JOIN socios ON socios.id = noticias.autor_id
              WHERE noticias.publicada = 1
              ORDER BY noticias.fijada DESC, noticias.creado_en DESC
              LIMIT $limite OFFSET $desde"
        );
    }

    public static function contar(): int
    {
        return (int) BaseDatos::valor('SELECT COUNT(*) FROM noticias WHERE publicada = 1');
    }

    public static function buscar(int $id): ?array
    {
        return BaseDatos::fila(
            'SELECT noticias.*, socios.nombre AS autor FROM noticias LEFT JOIN socios ON socios.id = noticias.autor_id
              WHERE noticias.id = ? AND noticias.publicada = 1',
            [$id]
        );
    }

    public static function crear(array $datos): int
    {
        return BaseDatos::insertar(
            'INSERT INTO noticias (titulo, contenido, imagen, enlace_video, video_archivo, fijada, autor_id) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$datos['titulo'], $datos['contenido'], $datos['imagen'], $datos['enlace_video'], $datos['video_archivo'], $datos['fijada'], $datos['autor_id']]
        );
    }

    /** Guarda los cambios de una noticia ya publicada. */
    public static function actualizar(int $id, array $datos): void
    {
        BaseDatos::consultar(
            'UPDATE noticias SET titulo = ?, contenido = ?, imagen = ?, enlace_video = ?, video_archivo = ?, fijada = ? WHERE id = ?',
            [$datos['titulo'], $datos['contenido'], $datos['imagen'], $datos['enlace_video'], $datos['video_archivo'], $datos['fijada'], $id]
        );
    }

    /** Fija la noticia arriba de todo, o la suelta si ya estaba fijada. Devuelve el nuevo estado. */
    public static function cambiarFijada(int $id): bool
    {
        BaseDatos::consultar('UPDATE noticias SET fijada = 1 - fijada, actualizado_en = actualizado_en WHERE id = ?', [$id]);
        return (bool) BaseDatos::valor('SELECT fijada FROM noticias WHERE id = ?', [$id]);
    }

    /** Anota que ya se avisó por correo a los socios. */
    public static function marcarAvisada(int $id): void
    {
        BaseDatos::consultar('UPDATE noticias SET avisada_en = NOW(), actualizado_en = actualizado_en WHERE id = ?', [$id]);
    }

    /** Elimina la noticia, sus reacciones y sus archivos (imagen y video). */
    public static function eliminar(int $id): void
    {
        $noticia = BaseDatos::fila('SELECT imagen, video_archivo FROM noticias WHERE id = ?', [$id]);
        if ($noticia) {
            self::borrarArchivo($noticia['imagen']);
            self::borrarArchivo($noticia['video_archivo']);
        }
        BaseDatos::consultar('DELETE FROM noticias WHERE id = ?', [$id]);
    }

    /** Borra un archivo de la carpeta de subidas (basename evita salir de la carpeta). */
    public static function borrarArchivo(?string $archivo): void
    {
        if ($archivo) {
            @unlink(BASE_PATH . '/publico/subidas/noticias/' . basename($archivo));
        }
    }

    /** Cantidad de cada tipo de reacción: ['me_gusta' => 3, ...] */
    public static function conteoReacciones(int $noticiaId): array
    {
        $conteo = array_fill_keys(array_keys(self::REACCIONES), 0);
        $filas = BaseDatos::filas('SELECT tipo, COUNT(*) AS total FROM reacciones WHERE noticia_id = ? GROUP BY tipo', [$noticiaId]);
        foreach ($filas as $fila) {
            $conteo[$fila['tipo']] = (int) $fila['total'];
        }
        return $conteo;
    }

    public static function reaccionDe(int $noticiaId, int $socioId): ?string
    {
        $tipo = BaseDatos::valor('SELECT tipo FROM reacciones WHERE noticia_id = ? AND socio_id = ?', [$noticiaId, $socioId]);
        return $tipo ?: null;
    }

    /** Agrega, cambia o quita (si toca la misma) la reacción del socio. */
    public static function reaccionar(int $noticiaId, int $socioId, string $tipo): void
    {
        $actual = self::reaccionDe($noticiaId, $socioId);
        if ($actual === $tipo) {
            BaseDatos::consultar('DELETE FROM reacciones WHERE noticia_id = ? AND socio_id = ?', [$noticiaId, $socioId]);
            return;
        }
        BaseDatos::consultar(
            'INSERT INTO reacciones (noticia_id, socio_id, tipo) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE tipo = VALUES(tipo), creado_en = NOW()',
            [$noticiaId, $socioId, $tipo]
        );
    }
}
