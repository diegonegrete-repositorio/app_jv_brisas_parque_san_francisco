<?php
/**
 * Pasarela de PRUEBA: no cobra dinero real.
 * Muestra una página que imita a la pasarela, con botones
 * "Aprobar pago" y "Rechazar pago", para probar todo el flujo en XAMPP.
 */
class PasarelaSimulada implements PasarelaPago
{
    public function iniciar(array $transaccion, array $socio): array
    {
        $codigoPasarela = 'SIM' . bin2hex(random_bytes(12));
        return ['url' => direccion('/pago/simulado?codigo=' . $codigoPasarela), 'codigo' => $codigoPasarela];
    }

    public function consultar(string $codigoPasarela): array
    {
        // El resultado lo decide el botón que se aprieta en la página simulada.
        $decision = $_SESSION['_pago_simulado'][$codigoPasarela] ?? 'pendiente';
        $transaccionGuardada = Transaccion::porCodigo($codigoPasarela);
        return [
            'estado'     => $decision,
            'orden'      => $transaccionGuardada['orden'] ?? null,
            'referencia' => $codigoPasarela,
            'respuesta'  => json_encode(['simulado' => true, 'decision' => $decision]),
        ];
    }
}
