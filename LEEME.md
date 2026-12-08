# App Junta de Vecinos Brisas del Parque San Francisco

Aplicación web para administrar socios, cuotas, pagos en línea y noticias de la
Junta de Vecinos Brisas del Parque San Francisco (Personalidad Jurídica
N° 342009 A54, Puente Alto).

Hecha con PHP 8, MySQL, Bootstrap 5, CSS y JavaScript. Pensada para que sea
fácil de usar por vecinos y adultos mayores: letra grande y ajustable, alto
contraste, botones amplios y menú simple.

## Inicio rápido (XAMPP)

1. Copiar esta carpeta a `C:\xampp\htdocs\App_junta_de_vecinos`.
2. Iniciar **Apache** y **MySQL** en el panel de XAMPP.
3. En <http://localhost/phpmyadmin> importar `base_de_datos/estructura.sql`
   y luego `base_de_datos/datos_ejemplo.sql`.
4. Abrir <http://localhost/App_junta_de_vecinos>
5. Ingresar como directiva con RUT `11.111.111-1` y clave `Admin2026!`,
   o como socia con RUT `12.345.678-5` y clave `Vecino2026`.

La guía completa (estructura, cómo agregar páginas, publicar en internet,
pagos con Flow, correos y respaldos) está en
[`documentacion/GUIA_PASO_A_PASO.md`](documentacion/GUIA_PASO_A_PASO.md).
