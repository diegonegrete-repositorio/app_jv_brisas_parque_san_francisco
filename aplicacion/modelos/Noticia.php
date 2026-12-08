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

    public static function listar(int $limite = 20, int $desde = 0): array
    {
        return BaseDatos::filas(
            "SELECT noticias.*, socios.nombre AS autor,
                    (SELECT COUNT(*) FROM reacciones WHERE reacciones.noticia_id = noticias.id) AS total_reacciones
               FROM noticias LEFT JOIN socios ON socios.id = noticias.autor_id
              WHERE noticias.publicada = 1
              ORDER BY noticias.creado_en DESC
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
            'INSERT INTO noticias (titulo, contenido, imagen, enlace_video, autor_id) VALUES (?, ?, ?, ?, ?)',
            [$datos['titulo'], $datos['contenido'], $datos['imagen'], $datos['enlace_video'], $datos['autor_id']]
        );
    }

    public static function eliminar(int $id): void
    {
        $noticia = BaseDatos::fila('SELECT imagen FROM noticias WHERE id = ?', [$id]);
        if ($noticia && $noticia['imagen']) {
            @unlink(BASE_PATH . '/publico/subidas/noticias/' . basename($noticia['imagen']));
        }
        BaseDatos::consultar('DELETE FROM noticias WHERE id = ?', [$id]);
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
