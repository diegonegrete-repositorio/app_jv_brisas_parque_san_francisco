-- =====================================================================
-- ACTUALIZACIÓN PASO 4: NOTICIAS
-- ---------------------------------------------------------------------
-- Agrega a la tabla "noticias":
--   - fijada:          para dejar una noticia importante siempre arriba
--   - video_archivo:   video corto subido desde el computador (MP4/WEBM)
--   - actualizado_en:  fecha de la última edición
--   - avisada_en:      cuándo se avisó por correo a los socios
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

ALTER TABLE noticias
  ADD COLUMN video_archivo  VARCHAR(255) NULL COMMENT 'Video subido (en publico/subidas/noticias)' AFTER enlace_video,
  ADD COLUMN fijada         TINYINT(1)   NOT NULL DEFAULT 0 COMMENT '1 = se muestra siempre primero' AFTER publicada,
  ADD COLUMN avisada_en     DATETIME     NULL COMMENT 'Cuándo se avisó por correo a los socios' AFTER fijada,
  ADD COLUMN actualizado_en DATETIME     NULL ON UPDATE CURRENT_TIMESTAMP AFTER creado_en,
  ADD INDEX indice_noticias_orden (publicada, fijada, creado_en);
