<?php
/**
 * Noticias para los socios: listado, detalle y reacciones.
 */
class ControladorNoticias
{
    private const POR_PAGINA = 10;

    public function mostrar(): void
    {
        $pagina = max(1, (int) ($_GET['pagina'] ?? 1));
        $total  = Noticia::contar();

        Vista::mostrar('noticias/listado', [
            'titulo'   => 'Noticias',
            'noticias' => Noticia::listar(self::POR_PAGINA, ($pagina - 1) * self::POR_PAGINA),
            'pagina'   => $pagina,
            'paginas'  => max(1, (int) ceil($total / self::POR_PAGINA)),
        ]);
    }

    public function ver(int $id): void
    {
        $noticia = Noticia::buscar($id);
        if (!$noticia) {
            http_response_code(404);
            Vista::mostrar('errores/404', ['titulo' => 'Noticia no encontrada']);
            return;
        }

        Vista::mostrar('noticias/ver', [
            'titulo'      => $noticia['titulo'],
            'noticia'     => $noticia,
            'conteo'      => Noticia::conteoReacciones($id),
            'miReaccion'  => Noticia::reaccionDe($id, Sesion::idUsuario()),
        ]);
    }

    public function reaccionar(int $id): void
    {
        $tipo = $_POST['tipo'] ?? '';
        if (Noticia::buscar($id) && array_key_exists($tipo, Noticia::REACCIONES)) {
            Noticia::reaccionar($id, Sesion::idUsuario(), $tipo);
        }

        // Si la petición viene desde JavaScript (sin recargar la página)
        if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch') {
            header('Content-Type: application/json');
            echo json_encode([
                'conteo'     => Noticia::conteoReacciones($id),
                'miReaccion' => Noticia::reaccionDe($id, Sesion::idUsuario()),
            ]);
            return;
        }
        redirigir("/noticias/$id#reacciones");
    }
}
