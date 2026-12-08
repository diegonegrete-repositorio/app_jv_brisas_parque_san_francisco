<?php
/*
 * ARCHIVO DE EJEMPLO. Cópielo con el nombre configuracion.php y complete sus datos.
 * configuracion.php no se sube a GitHub porque guarda claves (base de datos, Flow).
 */
/**
 * CONFIGURACIÓN GENERAL DE LA APP
 * ------------------------------------------------------------------
 * Este es el ÚNICO archivo que normalmente necesitas modificar
 * al instalar la app en tu computador (XAMPP) o en el hosting.
 */

return [

    // --- Datos de la Junta de Vecinos ----------------------------------
    'aplicacion' => [
        'nombre'        => 'Junta de Vecinos Brisas del Parque San Francisco',
        'nombre_corto'  => 'JV Brisas del Parque',
        'personalidad'  => 'Personalidad Jurídica N° 342009 A54',
        'comuna'        => 'Puente Alto',

        // Dirección donde se abre la app, SIN "/" al final.
        //  - En XAMPP (C:\xampp\htdocs\App_junta_de_vecinos):
        //        http://localhost/App_junta_de_vecinos
        //  - Con VirtualHost local (opcional):  http://jvbparquesanfrancisco.test
        //  - En el hosting real:                https://jvbparquesanfrancisco.cl
        'direccion'     => 'http://localhost/App_junta_de_vecinos',

        // true = muestra errores detallados (solo para desarrollo).
        // En el hosting real SIEMPRE debe ser false.
        'modo_desarrollo' => true,

        'zona_horaria'  => 'America/Santiago',
    ],

    // --- Base de datos MySQL (XAMPP trae usuario root sin clave) -------
    'base_datos' => [
        'host'     => '127.0.0.1',
        'puerto'   => 3306,
        'nombre'   => 'jv_brisas_parque',
        'usuario'  => 'root',
        'clave'    => '',
        'charset'  => 'utf8mb4',
    ],

    // --- Correos -------------------------------------------------------
    // 'archivo' = no envía nada: guarda cada correo como archivo .html en
    //            almacenamiento/correos/ (ideal para probar en XAMPP).
    // 'enviar'  = envía de verdad con la función mail() de PHP (en el hosting real).
    'correo' => [
        'modo'          => 'archivo',
        'remitente'     => 'no-responder@jvbparquesanfrancisco.cl',
        'nombre_remitente' => 'JV Brisas del Parque',
        // Correo donde llegan los resúmenes de cuotas para la directiva:
        'directiva'     => 'directiva@jvbparquesanfrancisco.cl',
    ],

    // --- Cuotas --------------------------------------------------------
    'cuotas' => [
        'monto_mensual'   => 1000,   // en pesos chilenos
        'dia_vencimiento' => 10,     // día del mes en que vence la cuota
    ],

    // --- Pagos en línea ------------------------------------------------
    // 'simulada' = pasarela de prueba (no cobra dinero real). Úsela en XAMPP.
    // 'flow'     = Flow.cl (acepta Webpay, tarjetas, transferencia, etc.)
    //              Requiere cuenta en flow.cl y la app publicada en internet.
    //              Ver documentacion/GUIA_PASO_A_PASO.md, paso 9.
    'pagos' => [
        'pasarela' => 'simulada',
        'flow' => [
            'clave_api'    => 'SU_API_KEY',
            'clave_secreta' => 'SU_SECRET_KEY',
            // Pruebas:     https://sandbox.flow.cl/api
            // Producción:  https://www.flow.cl/api
            'direccion_api'    => 'https://sandbox.flow.cl/api',
        ],
    ],
];
