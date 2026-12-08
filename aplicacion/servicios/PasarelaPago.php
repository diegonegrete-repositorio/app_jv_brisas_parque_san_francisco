<?php
/**
 * Contrato que cumple cualquier pasarela de pago (simulada, Flow, etc.).
 * Para agregar otra (Mercado Pago, Webpay, Khipu) basta crear una clase
 * que implemente estos dos métodos y registrarla en PasarelaPago::crear().
 */
interface PasarelaPago
{
    /**
     * Crea el cobro en la pasarela.
     * Devuelve ['url' => dirección a la que se envía al socio, 'codigo' => código que entrega la pasarela].
     */
    public function iniciar(array $transaccion, array $socio): array;

    /**
     * Consulta a la pasarela el estado real de un pago.
     * Devuelve ['estado' => 'aprobada'|'rechazada'|'pendiente', 'orden' => ..., 'referencia' => ..., 'respuesta' => ...]
     */
    public function consultar(string $codigoPasarela): array;
}
