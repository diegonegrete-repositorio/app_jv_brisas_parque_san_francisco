# Guía paso a paso · App Junta de Vecinos Brisas del Parque San Francisco

Personalidad Jurídica N° 342009 A54 · Puente Alto
Dominio previsto: **jvbparquesanfrancisco.cl**

Esta guía explica cómo instalar la app en tu computador con XAMPP, cómo está
ordenado el código, cómo seguir desarrollándola y cómo publicarla en internet.

---

## 1. ¿Por qué estas herramientas?

Las herramientas que ya conoces son una buena elección para este proyecto:

| Herramienta | Para qué se usa aquí |
|---|---|
| **PHP 8** | Toda la lógica: ingreso, socios, cuotas, pagos, noticias, correos. |
| **MySQL / MariaDB** (viene en XAMPP) | Guarda socios, cuotas, pagos y noticias. |
| **Bootstrap 5** | Diseño ordenado y adaptado a celulares sin escribir mucho CSS. |
| **CSS propio** | Colores de la junta, letra grande y alto contraste. |
| **JavaScript** | Detalles cómodos: tamaño de letra, total a pagar, reacciones sin recargar. |
| **XAMPP** | Servidor en tu computador para desarrollar y probar. |

No hace falta un "framework" grande (como Laravel). Para unos 400 socios, PHP
ordenado como está aquí es más simple de entender, de mantener y de subir a
cualquier hosting chileno barato. Bootstrap y la letra ya vienen **dentro** del
proyecto, así que la app funciona incluso sin internet en tu computador.

---

## 2. Cómo están ordenadas las carpetas

```
App_junta_de_vecinos/
├── .htaccess                  ← envía todas las visitas a la carpeta publico/
├── LEEME.md
├── publico/                   ← ÚNICA carpeta visible desde internet
│   ├── index.php              ← punto de entrada: TODAS las páginas pasan por aquí
│   ├── .htaccess              ← hace que las direcciones queden limpias
│   ├── manifest.webmanifest   ← permite "instalar" la app en el celular
│   ├── recursos/
│   │   ├── estilos/                   ← diseño (ver punto 4.2)
│   │   │   ├── base/                  ← lo común a todas las páginas (colores, encabezado…)
│   │   │   └── paginas/               ← un CSS por cada página PHP, con la misma ruta
│   │   ├── javascript/aplicacion.js   ← funciones del navegador
│   │   ├── imagenes/              ← logo de la junta e íconos para el celular
│   │   └── librerias/                 ← Bootstrap, íconos y letra (no modificar)
│   └── subidas/noticias/      ← imágenes que sube la directiva
├── aplicacion/                ← el código (no se ve desde internet)
│   ├── configuracion/configuracion.php  ← ★ datos de conexión, correo, pagos
│   ├── rutas.php              ← ★ mapa de direcciones de la app
│   ├── arranque.php           ← prepara todo antes de mostrar una página
│   ├── nucleo/                ← piezas básicas (enrutador, base de datos, sesión, correo…)
│   ├── controladores/         ← reciben la petición y deciden qué hacer
│   ├── modelos/               ← consultas a la base de datos
│   ├── servicios/             ← pasarelas de pago (prueba y Flow)
│   └── vistas/                ← el HTML de cada página
│       ├── plantillas/principal.php   ← encabezado, menú y pie comunes
│       ├── parciales/                 ← trozos reutilizables
│       ├── acceso/  socio/  noticias/  administracion/  errores/  correos/
├── base_de_datos/
│   ├── estructura.sql         ← crea la base de datos y sus tablas
│   ├── datos_ejemplo.sql      ← socios y cuotas de prueba
│   └── actualizacion_….sql    ← cambios para bases ya creadas (importar una vez)
├── almacenamiento/
│   ├── correos/               ← en modo prueba, aquí quedan los correos "enviados"
│   └── registros/             ← registro de errores de PHP
└── documentacion/             ← esta guía
```

**Cómo viaja una visita** (ejemplo: un socio abre `/mis-cuotas`):

1. `.htaccess` envía la visita a `publico/index.php`.
2. `index.php` carga `arranque.php` y `rutas.php`.
3. El **enrutador** busca `/mis-cuotas` en `rutas.php` → `ControladorCuotas`, función `mostrar`.
4. El **controlador** pide los datos al **modelo** `Cuota`.
5. El controlador entrega los datos a la **vista** `vistas/socio/cuotas.php`, que se muestra dentro de la plantilla.

Por eso la dirección queda limpia: `jvbparquesanfrancisco.cl/mis-cuotas`,
y al entrar a `jvbparquesanfrancisco.cl` se abre directamente el ingreso
(o el panel, si ya inició sesión), sin rutas como `/inicio/socios`.

---

## 3. Instalar en tu computador (XAMPP)

### 3.1 Instalar XAMPP
1. Descarga XAMPP desde <https://www.apachefriends.org/es/> (versión con **PHP 8.1 o superior**).
2. Instálalo en `C:\xampp`.
3. Abre el **Panel de control de XAMPP** y presiona **Start** en **Apache** y **MySQL**.

### 3.2 Copiar el proyecto
1. Descomprime el archivo `.zip`.
2. Copia **el contenido** para que quede así:
   `C:\xampp\htdocs\App_junta_de_vecinos\publico\index.php`
   (es decir, dentro de `App_junta_de_vecinos` deben verse las carpetas `publico`, `aplicacion`, etc.).

### 3.3 Crear la base de datos
1. Abre <http://localhost/phpmyadmin>.
2. Pestaña **Importar** → **Seleccionar archivo** → `base_de_datos/estructura.sql` → **Importar**.
   Esto crea la base `jv_brisas_parque` con todas sus tablas.
3. (Para probar) Selecciona la base `jv_brisas_parque` → **Importar** → `base_de_datos/datos_ejemplo.sql`.

> **¿Ya tenías la base creada de antes?** No la borres. Cuando una versión nueva
> de la app trae un archivo `base_de_datos/actualizacion_….sql`, impórtalo
> una sola vez: phpMyAdmin → clic en la base `jv_brisas_parque` → **Importar** →
> elige el archivo → **Importar**. Hoy existe:
> - `actualizacion_paso3_cuotas_y_pagos.sql` (permite anular pagos).
> - `actualizacion_paso4_noticias.sql` (noticias fijadas, videos subidos y avisos por correo).
>
> Impórtalos en orden (primero el del paso 3 y luego el del paso 4).
>
> Si instalas desde cero con `estructura.sql`, no necesitas estos archivos.

### 3.4 Revisar la configuración
Abre `aplicacion/configuracion/configuracion.php`. Para XAMPP ya viene listo:

```php
'direccion' => 'http://localhost/App_junta_de_vecinos',
'usuario'   => 'root',
'clave'     => '',
```

Si tu MySQL tiene clave, escríbela en `'clave'`.

### 3.5 Abrir la app
Entra a <http://localhost/App_junta_de_vecinos>

| Usuario de prueba | RUT | Clave |
|---|---|---|
| Directiva (administrador) | 11.111.111-1 | `Admin2026!` |
| Socia María Soto | 12.345.678-5 | `Vecino2026` |
| Socio Juan Pérez | 98.765.432-5 | `Vecino2026` |
| Socia Rosa Fuentes (sin correo) | 15.678.901-1 | `Vecino2026` |

Se puede ingresar con el **RUT** (con o sin puntos) o con el **correo**.

### 3.6 Ver los correos de prueba
En XAMPP no se envían correos reales. Cada correo (comprobante de pago,
recuperar clave, bienvenida, resumen para la directiva) se guarda como archivo
en `almacenamiento/correos/`. Ábrelo con doble clic para verlo en el navegador.

---

## 4. Qué hace la app hoy (según el diagrama)

**Socio**
- Iniciar sesión con RUT o correo · Recuperar clave por correo · Actualizar correo y clave.
- Ver noticias y **reaccionar** (👍 Me gusta, ❤️ Me encanta, 👏 Aplauso).
- Ver cuotas **pendientes** y **pagadas**, marcar cuáles pagar y **pagar en línea**.
- Ver e imprimir el **comprobante** (también le llega por correo).
- Botones **A− / A+** para agrandar la letra; menú inferior grande en el celular.

**Administrador (directiva)**
- Panel con resumen: socios activos, recaudado y pendiente del mes.
- **Lista de socios** con búsqueda (nombre, RUT o correo) y filtros **Todos / Al día / Con deuda**.
- **Ficha del socio**: datos de contacto, deuda actual, cuotas pendientes, pagos realizados y último ingreso a la app.
- **Ingresar socio** (nombre, RUT validado, correo) con clave temporal fácil de dictar.
- **Editar socio**: corregir nombre, RUT, correo, teléfono, dirección o tipo (socio / directiva).
- **Importar socios desde Excel** (ver punto 7) y **exportar la lista a Excel** (respeta la búsqueda y el filtro).
- **Eliminar socio**: se desactiva, no puede ingresar, y se conserva su historial.
- **Socios eliminados**: lista aparte con botón **Reactivar** (vuelve con sus datos y su clave).
- Generar **clave temporal** para socios sin correo que olvidaron su clave.
- **Publicar noticias** con imagen, video de YouTube o **video corto subido** (MP4/WEBM hasta 20 MB).
- **Editar una noticia** ya publicada: cambiar texto, cambiar o quitar la imagen y el video.
- **Fijar una noticia** arriba de todo (aparece con la etiqueta "Importante" para los socios).
- **Avisar por correo** a todos los socios con correo cuando se publica (casilla al publicar o editar).
- Lista de noticias con el **detalle de reacciones** (👍 ❤️ 👏) de cada una; eliminar noticias (también borra sus archivos).
- **Generar las cuotas del mes** para todos los socios.
- Detalle de cuotas **pagadas** y **pendientes**, con filtro por mes y socio.
- **Exportar a Excel** · Botón rápido **Pagó en efectivo** por cuota.
- **Registrar un pago en la ficha del socio**: marcar una o varias cuotas, elegir
  **efectivo o transferencia** y anotar una referencia (N° de transferencia o recibo).
  Se envía el comprobante por correo y se abre para imprimirlo.
- **Registro de pagos**: todos los pagos recibidos, con filtros por **fecha**, **medio de pago**,
  **estado** y socio o N° de comprobante; totales por medio de pago y **exportar a Excel**.
- **Anular un pago** registrado por error (desde su comprobante, escribiendo el motivo).
  El pago no se borra: queda marcado **ANULADO** y sus cuotas vuelven a quedar pendientes.
  Si era un pago en línea, la devolución del dinero se hace en el sitio de la pasarela.
- **Eliminar una cuota pendiente** (socio exento ese mes o cuota creada por error).
  Las cuotas pagadas no se pueden eliminar: primero se anula el pago.
- **Enviar resumen** de cuotas por correo a la directiva.
- **Recordar deuda a los socios**: envía un correo amable a cada socio con cuotas vencidas,
  con el detalle y un botón para pagar en línea. Avisa cuántos deudores no tienen correo.

**Sistema**
- Envía comprobante al socio al pagar · Envía resumen a la directiva · Envía recordatorios de deuda.
- Registra cada intento de pago (tabla `transacciones_pago`) como respaldo.

---

## 4.1 Paleta de colores (tomada del logo)

| Color | Código | Dónde se usa |
|---|---|---|
| Verde bosque | `#1A4B20` | Títulos, encabezado, pie de página |
| Verde hoja | `#1E7B34` | Botones principales, menú activo |
| Celeste cielo | `#A9E9FE` | Fondos suaves, saludo de bienvenida |
| Azul cordillera | `#4A6A92` | Enlaces y detalles |
| Café tronco | `#97500F` | Montos pendientes y avisos |
| Dorado sol | `#F2A541` | Botón "Pagar" (acento) |

Los colores están definidos una sola vez en
`publico/recursos/estilos/base/1_fuente_y_colores.css` (sección `:root`). Para
cambiar un color en toda la app basta con cambiarlo ahí.

## 4.2 Estilos: un CSS por página

Cada página PHP tiene su propio archivo CSS, **con la misma ruta**:

| Página (vista PHP) | Su CSS |
|---|---|
| `aplicacion/vistas/administracion/socios/ficha.php` | `publico/recursos/estilos/paginas/administracion/socios/ficha.css` |
| `aplicacion/vistas/noticias/ver.php` | `publico/recursos/estilos/paginas/noticias/ver.css` |
| `aplicacion/vistas/acceso/ingresar.php` | `publico/recursos/estilos/paginas/acceso/ingresar.css` |

La app carga en cada página, en este orden:

1. `base/1_fuente_y_colores.css` — letra y paleta de colores.
2. `base/2_general.css` — cuerpo, títulos, botones, tarjetas, formularios, tablas, impresión.
3. `base/3_encabezado_y_pie.css` — encabezado con el logo, menús y pie.
4. `base/4_componentes.css` — piezas que aparecen en **varias** páginas (cifras,
   estados de cuota, lista de cuotas, tarjeta de noticia…). Están aquí para no
   repetirlas: si se cambian, cambian en todas las páginas que las usan.
5. `paginas/<ruta de la vista>.css` — solo lo de esa página.

**Regla:** si un estilo se usa en una sola página, va en el CSS de esa página.
Si se usa en dos o más, va en `base/4_componentes.css`. Al crear una página
nueva, crea también su CSS con la misma ruta (la app lo carga sola; si no existe,
la página igual funciona con los estilos de `base/`).

## 5. (Opcional) Ver la app en la raíz, como en internet

Para que en tu computador se abra en `http://jvbparquesanfrancisco.test`
(igual que será `https://jvbparquesanfrancisco.cl`):

1. Abre como administrador el Bloc de notas y edita `C:\Windows\System32\drivers\etc\hosts`. Agrega:
   ```
   127.0.0.1   jvbparquesanfrancisco.test
   ```
2. Edita `C:\xampp\apache\conf\extra\httpd-vhosts.conf` y agrega al final:
   ```apache
   <VirtualHost *:80>
       ServerName localhost
       DocumentRoot "C:/xampp/htdocs"
   </VirtualHost>

   <VirtualHost *:80>
       ServerName jvbparquesanfrancisco.test
       DocumentRoot "C:/xampp/htdocs/App_junta_de_vecinos/publico"
       <Directory "C:/xampp/htdocs/App_junta_de_vecinos/publico">
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```
3. En `configuracion.php` cambia `'direccion' => 'http://jvbparquesanfrancisco.test'`.
4. Reinicia Apache en el panel de XAMPP.

---

## 6. Cómo agregar una página nueva (ejemplo)

Supongamos que quieres una página **"Contacto de la directiva"** en `/contacto`.

1. **Ruta** — en `aplicacion/rutas.php`:
   ```php
   $enrutador->mostrar('/contacto', [ControladorContacto::class, 'mostrar'], 'socio');
   ```
2. **Controlador** — crea `aplicacion/controladores/ControladorContacto.php`:
   ```php
   <?php
   /** Página de contacto de la directiva. */
   class ControladorContacto
   {
       public function mostrar(): void
       {
           Vista::mostrar('socio/contacto', ['titulo' => 'Contacto']);
       }
   }
   ```
3. **Vista** — crea `aplicacion/vistas/socio/contacto.php` con el HTML (usa las clases `tarjeta`, `btn btn-primary`, etc.).
4. **Estilos** (opcional) — crea `publico/recursos/estilos/paginas/socio/contacto.css` con lo propio de esa página.
5. **Menú** (opcional) — agrega el enlace en `aplicacion/vistas/plantillas/principal.php`, en la lista `$menu`.

Reglas que conviene mantener:
- Mostrar texto siempre con `escapar(...)` (evita ataques).
- Formularios con `método post` deben llevar `<?= campo_seguridad() ?>`.
- Consultas a la base siempre con `?` y parámetros: `BaseDatos::filas('... WHERE id = ?', [$id])`.
- Direcciones internas con `direccion('/ruta')`; archivos de `recursos` con `recurso('...')`.

---

## 7. Cargar la lista real de socios (Excel)

1. Ingresa como directiva → **Socios** → **Importar Excel**.
2. Descarga la **plantilla**, ábrela en Excel y pega los datos en este orden:
   `RUT · Nombre · Correo · Teléfono · Dirección`.
3. Excel → **Archivo → Guardar como → CSV UTF-8 (delimitado por comas)**.
4. Sube el archivo. La app:
   - valida cada RUT (dígito verificador) y omite repetidos o inválidos (te muestra la lista);
   - a quienes tienen correo les envía un enlace para **crear su clave** (válido 7 días);
   - a quienes no tienen correo, la directiva les genera una clave con el botón **Clave**.
5. Luego usa **Cuotas → Generar cuotas del mes**.

---

## 8. Publicar en internet

Para que los vecinos entren desde su celular se necesitan dos cosas:

1. **Dominio** `jvbparquesanfrancisco.cl` — se compra en NIC Chile (<https://www.nic.cl>), pago anual.
2. **Hosting** con **PHP 8.1+, MySQL, certificado SSL (https) y cPanel**. Hay varias empresas chilenas con planes básicos suficientes para 400 socios.

Pasos:
1. En cPanel crea una base de datos MySQL y un usuario; importa `estructura.sql` con phpMyAdmin (**no** importes `datos_ejemplo.sql`).
2. Sube los archivos. Lo ideal es que el dominio apunte a la carpeta `publico/`.
   Si el hosting no lo permite, sube todo a `public_html/` y el `.htaccess` de la raíz se encarga de proteger el resto.
3. En `configuracion.php`:
   ```php
   'direccion'       => 'https://jvbparquesanfrancisco.cl',
   'modo_desarrollo' => false,
   // base_datos: nombre, usuario y clave que creaste en cPanel
   'correo' => ['modo' => 'enviar', ...],
   ```
4. Crea la cuenta de la directiva: inserta un administrador en phpMyAdmin (ver punto 11) o importa temporalmente los datos de ejemplo y **cambia de inmediato** la clave del administrador de prueba y elimina los socios de prueba.
5. Activa https en el hosting (normalmente es gratis con "Let's Encrypt").

**Instalar en el celular:** al abrir la app en Chrome (Android) aparece "Agregar a pantalla principal"; en iPhone, Safari → Compartir → "Agregar a inicio". Queda un ícono como una app, sin pasar por tiendas de aplicaciones.

---

## 9. Pagos en línea reales (Flow)

La app ya trae la conexión con **Flow** (permite pagar con Webpay, tarjetas de débito/crédito y transferencia).

1. Crea una cuenta de comercio en <https://www.flow.cl> a nombre de la junta (con el RUT de la organización).
2. Primero prueba en el **ambiente de pruebas** <https://sandbox.flow.cl>: obtén tu `clave_api` y `clave_secreta`.
3. En `configuracion.php`:
   ```php
   'pagos' => [
       'pasarela' => 'flow',
       'flow' => [
           'clave_api'     => 'TU_API_KEY',
           'clave_secreta' => 'TU_SECRET_KEY',
           'direccion_api' => 'https://sandbox.flow.cl/api',   // luego https://www.flow.cl/api
       ],
   ],
   ```
4. Flow necesita que la app esté **en internet** (no funciona con localhost), porque avisa cada pago a `https://jvbparquesanfrancisco.cl/pago/confirmacion`.
5. Haz pagos de prueba; cuando todo funcione, cambia a las claves y dirección de producción.
6. Revisa las **comisiones** vigentes de Flow antes de decidir; Mercado Pago o Webpay directo son alternativas. Para agregar otra pasarela se crea una clase en `aplicacion/servicios/` que cumpla `PasarelaPago` (dos funciones: `iniciar` y `consultar`).

Mientras tanto, la pasarela **simulada** permite probar todo el recorrido: el
socio elige cuotas → confirma → ve una página de prueba con "Aprobar pago" /
"Rechazar pago" → recibe su comprobante.

> Importante: la conexión con Flow está escrita según su documentación pública,
> pero **debe probarse en sandbox** antes de cobrar dinero real.

---

## 10. Correos reales

En el hosting, `'modo' => 'enviar'` usa la función `mail()` de PHP, que suele
funcionar en cPanel. Para que los correos no lleguen a "spam" se recomienda:

- crear la casilla `no-responder@jvbparquesanfrancisco.cl` en el hosting;
- más adelante, cambiar a envío por SMTP con la librería PHPMailer (se reemplaza solo el archivo `aplicacion/nucleo/Correo.php`).

**Ojo con los avisos masivos** (noticias y recordatorios de deuda): muchos hostings
limitan cuántos correos se envían por hora (por ejemplo 100 a 500). Con más de
400 socios, conviene preguntar ese límite al contratar el hosting o usar un
servicio de envío masivo (Brevo, Mailjet, Amazon SES) a través de SMTP.

**Videos subidos:** XAMPP acepta archivos de hasta 40 MB, pero algunos hostings
permiten menos. Si al subir un video aparece "El archivo es demasiado grande
para el servidor", pide al hosting subir `upload_max_filesize` y `post_max_size`
a 25M, o publica el video en YouTube y pega el enlace.

---

## 11. Tareas frecuentes

**Crear un administrador desde phpMyAdmin** (pestaña SQL). Primero genera la
clave cifrada creando un archivo temporal `publico/cifrar.php` con
`<?php echo password_hash('TuClaveSegura', PASSWORD_DEFAULT);`, ábrelo en el
navegador, copia el resultado y **borra el archivo**. Luego:

```sql
INSERT INTO socios (rut, nombre, correo, clave_cifrada, rol, fecha_ingreso)
VALUES ('123456785', 'Nombre Presidente', 'correo@ejemplo.cl', 'PEGA_AQUI_LA_CLAVE_CIFRADA', 'administrador', CURDATE());
```
(el RUT va sin puntos ni guion).

**Respaldo de la base de datos:** phpMyAdmin → base `jv_brisas_parque` → **Exportar** → Rápido → SQL. Hazlo al menos una vez al mes (el hosting también suele tener respaldos automáticos).

**Un vecino pagó varias cuotas en la sede:** Socios → abrir su ficha → marcar las cuotas →
"¿Cómo pagó?" → **Registrar pago** → imprimir el comprobante si no tiene correo.

**Se registró un pago por error:** abrir el comprobante (desde la ficha o el Registro de pagos) →
**Anular este pago** → escribir el motivo → confirmar. Luego registrar el pago correcto.

**Cuadrar la caja del mes:** Cuotas → **Registro de pagos** → Desde / Hasta = el mes →
Medio de pago = Efectivo → **Filtrar**. El total de arriba es lo que debería haber en caja.

**Cambiar el monto de la cuota:** `configuracion.php` → `'monto_mensual'`, o al generar las cuotas del mes.

**Guardar los cambios en GitHub:** en VS Code, ícono **Control de código fuente**
(Ctrl+Shift+G) → escribe un mensaje corto (ej: "Paso 4: noticias") → **Commit** →
**Sync Changes**. Tu `configuracion.php` nunca se sube (tiene claves); en GitHub
queda `configuracion.ejemplo.php` para copiarlo en otro computador.

**Avisar algo urgente (corte de agua, reunión):** Noticias → **Publicar noticia** →
activar **Fijar arriba de todo** y **Avisar por correo** → **Publicar**. Cuando
pase el aviso, en la lista de noticias presiona **Soltar**.

**Ver errores:** `almacenamiento/registros/errores-php.log`.

---

## 12. Seguridad incluida

- Claves guardadas cifradas (`password_hash`), nunca en texto.
- Consultas preparadas (evitan "inyección SQL").
- Código de seguridad en cada formulario (evita envíos falsos desde otros sitios).
- Bloqueo de 10 minutos tras 5 intentos de ingreso fallidos.
- Enlaces de recuperación de clave de un solo uso y con vencimiento.
- Las imágenes subidas se revisan (solo JPG, PNG, WEBP, máx. 5 MB) y en esa carpeta no se puede ejecutar PHP.
- Las carpetas `aplicacion`, `base_de_datos` y `almacenamiento` no se pueden abrir desde el navegador.

---

## 13. Próximos pasos sugeridos

1. Probar todo en XAMPP con los usuarios de prueba y anotar cambios de textos o diseño.
2. Cuando llegue la lista de socios, importarla en XAMPP para revisar que quede bien.
3. Contratar dominio y hosting, y publicar.
4. Crear la cuenta de Flow y probar en sandbox.
5. Ideas futuras: avisos por WhatsApp, actas de reuniones, reserva de la sede, votaciones.
