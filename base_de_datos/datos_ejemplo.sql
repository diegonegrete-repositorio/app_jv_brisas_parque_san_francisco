-- =====================================================================
--  Datos de ejemplo para probar la app. ¡No usar en producción!
--
--  Administrador:  RUT 11.111.111-1   clave: Admin2026!
--  Socios:         RUT 12.345.678-5   clave: Vecino2026  (y los demás igual)
-- =====================================================================
SET NAMES utf8mb4;
USE jv_brisas_parque;

INSERT INTO socios (rut, nombre, correo, telefono, direccion, clave_cifrada, rol, fecha_ingreso) VALUES
('111111111', 'Administrador Directiva', 'directiva@ejemplo.cl', '+56 9 1111 1111', 'Sede social',
 '$2y$10$Op4vxDT6e59ZLxy3DyCn9e/8kyVQ.qi6GlM8wLM3bvbq1deoQWQRW', 'administrador', '2025-01-01'),
('123456785', 'María Soto González', 'maria.soto@ejemplo.cl', '+56 9 2222 2222', 'Pasaje Los Aromos 123',
 '$2y$10$UCPOEIm7/qjZ/CmeIzIQU.Bk/GKo22RoTJ/GKwTC1lwNdqEuPAR2u', 'socio', '2025-03-15'),
('987654325', 'Juan Pérez Muñoz', 'juan.perez@ejemplo.cl', '+56 9 3333 3333', 'Pasaje Los Aromos 145',
 '$2y$10$UCPOEIm7/qjZ/CmeIzIQU.Bk/GKo22RoTJ/GKwTC1lwNdqEuPAR2u', 'socio', '2025-05-02'),
('156789011', 'Rosa Fuentes Díaz', NULL, '+56 9 4444 4444', 'Calle Las Brisas 870',
 '$2y$10$UCPOEIm7/qjZ/CmeIzIQU.Bk/GKo22RoTJ/GKwTC1lwNdqEuPAR2u', 'socio', '2025-07-20');

-- Cuotas de los últimos meses para los socios de ejemplo (ids 2 a 4)
INSERT INTO cuotas (socio_id, periodo, monto, vencimiento) VALUES
(2, '2026-09', 1000, '2026-09-10'), (2, '2026-10', 1000, '2026-10-10'),
(2, '2026-11', 1000, '2026-11-10'), (2, '2026-12', 1000, '2026-12-10'),
(3, '2026-09', 1000, '2026-09-10'), (3, '2026-10', 1000, '2026-10-10'),
(3, '2026-11', 1000, '2026-11-10'), (3, '2026-12', 1000, '2026-12-10'),
(4, '2026-11', 1000, '2026-11-10'), (4, '2026-12', 1000, '2026-12-10');

-- Un pago ya realizado por María (septiembre y octubre)
INSERT INTO pagos (socio_id, monto_total, metodo, codigo, creado_en) VALUES
(2, 2000, 'en_linea', 'JV-000001', '2026-10-05 18:30:00');
UPDATE cuotas SET estado = 'pagada', pago_id = 1, pagada_en = '2026-10-05 18:30:00'
 WHERE socio_id = 2 AND periodo IN ('2026-09', '2026-10');

INSERT INTO noticias (titulo, contenido, enlace_video, autor_id, creado_en) VALUES
('¡Bienvenidos a la nueva app de la Junta de Vecinos!',
 'Queridos vecinos y vecinas:\n\nDesde hoy pueden revisar las noticias de nuestra junta, ver sus cuotas y pagarlas desde el celular o computador.\n\nSi necesita ayuda, acérquese a la sede social los sábados de 10:00 a 13:00 horas.',
 NULL, 1, '2026-12-01 10:00:00'),
('Operativo de limpieza en la plaza',
 'Este sábado a las 10:00 realizaremos un operativo de limpieza en la plaza del pasaje Los Aromos. ¡Traiga guantes y buena disposición! Habrá café y sopaipillas para todos.',
 NULL, 1, '2026-12-05 09:00:00');

INSERT INTO reacciones (noticia_id, socio_id, tipo) VALUES
(1, 2, 'me_encanta'), (1, 3, 'me_gusta'), (2, 2, 'aplauso');
