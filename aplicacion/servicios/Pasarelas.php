<?php
/**
 * Entrega la pasarela de pago elegida en config.php ('pagos.pasarela').
 */
final class Pasarelas
{
    public static function actual(): PasarelaPago
    {
        return match (configuracion('pagos.pasarela')) {
            'flow'     => new PasarelaFlow(configuracion('pagos.flow')),
            'simulada' => new PasarelaSimulada(),
            default    => throw new RuntimeException('Pasarela de pago desconocida en config.php'),
        };
    }
}
