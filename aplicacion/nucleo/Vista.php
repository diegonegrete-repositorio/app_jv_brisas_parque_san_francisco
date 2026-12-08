<?php
/**
 * Muestra una vista (archivo de aplicacion/vistas) dentro de la plantilla general.
 */
class Vista
{
    public static function mostrar(string $vista, array $datos = [], string $plantilla = 'principal'): void
    {
        // Estilos comunes + el CSS propio de esta página (se usan en la plantilla)
        $hojasDeEstilo = hojas_de_estilo($vista);

        extract($datos, EXTR_SKIP);

        ob_start();
        require BASE_PATH . "/aplicacion/vistas/$vista.php";
        $contenido = ob_get_clean();

        require BASE_PATH . "/aplicacion/vistas/plantillas/$plantilla.php";
    }

    /** Devuelve el HTML de una vista como texto (útil para correos). */
    public static function texto(string $vista, array $datos = []): string
    {
        extract($datos, EXTR_SKIP);
        ob_start();
        require BASE_PATH . "/aplicacion/vistas/$vista.php";
        return ob_get_clean();
    }
}
