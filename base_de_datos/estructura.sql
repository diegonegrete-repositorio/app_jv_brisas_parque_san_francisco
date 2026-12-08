-- =====================================================================
--  Base de datos: Junta de Vecinos Brisas del Parque San Francisco
--  Importar en phpMyAdmin (XAMPP): pestaña "Importar" > este archivo.
--  Luego importar datos_ejemplo.sql (opcional, para probar).
-- =====================================================================

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS jv_brisas_parque
  CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE jv_brisas_parque;

-- ---------------------------------------------------------------------
-- Socios (vecinos) y administradores de la directiva
-- Un socio "eliminado" se desactiva (activo = 0) para conservar su
-- historial de pagos; no se borra de la base de datos.
-- ---------------------------------------------------------------------
CREATE TABLE socios (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  rut             VARCHAR(10)  NOT NULL UNIQUE COMMENT 'Sin puntos ni guion, ej: 12345678K',
  nombre          VARCHAR(120) NOT NULL,
  correo           VARCHAR(150) NULL UNIQUE,
  telefono        VARCHAR(20)  NULL,
  direccion       VARCHAR(150) NULL,
  clave_cifrada   VARCHAR(255) NOT NULL,
  rol             ENUM('socio','administrador') NOT NULL DEFAULT 'socio',
  activo          TINYINT(1)   NOT NULL DEFAULT 1,
  fecha_ingreso   DATE         NOT NULL,
  ultimo_acceso   DATETIME     NULL,
  creado_en       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  eliminado_en    DATETIME     NULL,
  INDEX indice_socios_activo (activo),
  INDEX indice_socios_nombre (nombre)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Recuperación de clave (enlace temporal enviado por correo)
-- ---------------------------------------------------------------------
CREATE TABLE recuperaciones_clave (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  socio_id    INT UNSIGNED NOT NULL,
  codigo_cifrado CHAR(64)     NOT NULL UNIQUE,
  expira_en   DATETIME     NOT NULL,
  usado_en    DATETIME     NULL,
  creado_en   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (socio_id) REFERENCES socios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Noticias publicadas por la directiva (con imagen y/o video)
-- ---------------------------------------------------------------------
CREATE TABLE noticias (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  titulo      VARCHAR(180) NOT NULL,
  contenido   TEXT         NOT NULL,
  imagen      VARCHAR(255) NULL COMMENT 'Nombre del archivo en publico/subidas/noticias',
  enlace_video   VARCHAR(255) NULL COMMENT 'Enlace de YouTube',
  video_archivo  VARCHAR(255) NULL COMMENT 'Video subido (en publico/subidas/noticias)',
  autor_id    INT UNSIGNED NULL,
  publicada   TINYINT(1)   NOT NULL DEFAULT 1,
  fijada      TINYINT(1)   NOT NULL DEFAULT 0 COMMENT '1 = se muestra siempre primero',
  avisada_en  DATETIME     NULL COMMENT 'Cuándo se avisó por correo a los socios',
  creado_en   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en DATETIME  NULL ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (autor_id) REFERENCES socios(id) ON DELETE SET NULL,
  INDEX indice_noticias_fecha (publicada, creado_en),
  INDEX indice_noticias_orden (publicada, fijada, creado_en)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Reacciones de los socios a las noticias (una por socio y noticia)
-- ---------------------------------------------------------------------
CREATE TABLE reacciones (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  noticia_id  INT UNSIGNED NOT NULL,
  socio_id    INT UNSIGNED NOT NULL,
  tipo        ENUM('me_gusta','me_encanta','aplauso') NOT NULL,
  creado_en   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unico_reaccion (noticia_id, socio_id),
  FOREIGN KEY (noticia_id) REFERENCES noticias(id) ON DELETE CASCADE,
  FOREIGN KEY (socio_id)   REFERENCES socios(id)   ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Pagos: cada pago puede cubrir una o varias cuotas.
-- Un pago registrado por error se ANULA (no se borra): queda en el
-- historial con el motivo, y sus cuotas vuelven a quedar pendientes.
-- ---------------------------------------------------------------------
CREATE TABLE pagos (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  socio_id        INT UNSIGNED NOT NULL,
  monto_total     INT UNSIGNED NOT NULL,
  metodo          ENUM('en_linea','efectivo','transferencia') NOT NULL,
  codigo          VARCHAR(20)  NOT NULL UNIQUE COMMENT 'N° de comprobante',
  referencia      VARCHAR(100) NULL COMMENT 'Código de la pasarela de pago',
  registrado_por  INT UNSIGNED NULL COMMENT 'Administrador que registró un pago presencial',
  estado            ENUM('vigente','anulado') NOT NULL DEFAULT 'vigente',
  anulado_en        DATETIME     NULL,
  anulado_por       INT UNSIGNED NULL COMMENT 'Administrador que anuló el pago',
  motivo_anulacion  VARCHAR(255) NULL,
  cuotas_anuladas   TEXT         NULL COMMENT 'Copia de las cuotas que cubría el pago anulado',
  creado_en       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX indice_pagos_fecha (creado_en),
  FOREIGN KEY (socio_id)       REFERENCES socios(id),
  FOREIGN KEY (registrado_por) REFERENCES socios(id) ON DELETE SET NULL,
  CONSTRAINT relacion_pagos_anulado_por FOREIGN KEY (anulado_por) REFERENCES socios(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Transacciones con la pasarela de pago (Flow, simulada, etc.)
-- Se crea al apretar "Pagar" y se completa cuando la pasarela confirma.
-- Sirve de respaldo: queda registro de cada intento, aprobado o no.
-- ---------------------------------------------------------------------
CREATE TABLE transacciones_pago (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  socio_id      INT UNSIGNED NOT NULL,
  orden         VARCHAR(40)  NOT NULL UNIQUE COMMENT 'N° de orden enviado a la pasarela',
  pasarela      VARCHAR(20)  NOT NULL,
  cuotas_ids    VARCHAR(500) NOT NULL COMMENT 'Ids de cuotas separados por coma',
  monto         INT UNSIGNED NOT NULL,
  codigo_pasarela VARCHAR(120) NULL UNIQUE COMMENT 'Código (token) que entrega la pasarela',
  estado        ENUM('iniciada','aprobada','rechazada','anulada') NOT NULL DEFAULT 'iniciada',
  pago_id       INT UNSIGNED NULL,
  respuesta     TEXT         NULL COMMENT 'Respuesta de la pasarela (respaldo)',
  creado_en     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (socio_id) REFERENCES socios(id),
  FOREIGN KEY (pago_id)  REFERENCES pagos(id) ON DELETE SET NULL,
  INDEX indice_tx_estado (estado)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Cuotas mensuales de cada socio
-- ---------------------------------------------------------------------
CREATE TABLE cuotas (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  socio_id      INT UNSIGNED NOT NULL,
  periodo       CHAR(7)      NOT NULL COMMENT 'Formato AAAA-MM, ej: 2026-03',
  monto         INT UNSIGNED NOT NULL,
  vencimiento   DATE         NOT NULL,
  estado        ENUM('pendiente','pagada') NOT NULL DEFAULT 'pendiente',
  pago_id       INT UNSIGNED NULL,
  pagada_en     DATETIME     NULL,
  creado_en     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unico_cuota_socio_periodo (socio_id, periodo),
  FOREIGN KEY (socio_id) REFERENCES socios(id),
  FOREIGN KEY (pago_id)  REFERENCES pagos(id) ON DELETE SET NULL,
  INDEX indice_cuotas_estado (estado, periodo)
) ENGINE=InnoDB;
