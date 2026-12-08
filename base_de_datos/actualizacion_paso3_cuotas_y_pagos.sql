-- =====================================================================
-- ACTUALIZACIÓN PASO 3: CUOTAS Y PAGOS
-- ---------------------------------------------------------------------
-- Agrega a la tabla "pagos" lo necesario para ANULAR un pago
-- registrado por error, dejando constancia de quién, cuándo y por qué.
--
-- Cómo usarlo (una sola vez):
--   1. Abra phpMyAdmin (http://localhost/phpmyadmin).
--   2. A la izquierda, haga clic en la base "jv_brisas_parque".
--   3. Pestaña "Importar" → elija este archivo → botón "Importar".
--
-- Si instala la base desde cero con estructura.sql, NO necesita este
-- archivo: estructura.sql ya trae estos cambios.
-- =====================================================================

SET NAMES utf8mb4;
USE jv_brisas_parque;

ALTER TABLE pagos
  ADD COLUMN estado            ENUM('vigente','anulado') NOT NULL DEFAULT 'vigente' AFTER registrado_por,
  ADD COLUMN anulado_en        DATETIME     NULL AFTER estado,
  ADD COLUMN anulado_por       INT UNSIGNED NULL COMMENT 'Administrador que anuló el pago' AFTER anulado_en,
  ADD COLUMN motivo_anulacion  VARCHAR(255) NULL AFTER anulado_por,
  ADD COLUMN cuotas_anuladas   TEXT         NULL COMMENT 'Copia de las cuotas que cubría el pago anulado' AFTER motivo_anulacion,
  ADD INDEX indice_pagos_fecha (creado_en),
  ADD CONSTRAINT relacion_pagos_anulado_por FOREIGN KEY (anulado_por) REFERENCES socios(id) ON DELETE SET NULL;
