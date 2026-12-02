# Auditoría de limpieza — Fase A

**Fecha:** 2026-11-16  
**Alcance:** inspección estática, solo lectura. El único archivo creado para esta entrega es este informe.

## Alcance y comprobación previa

- `package.json`: los scripts son `vite` y `vite build`; no aparece `node api.js`.
- `vite.config.js`: contiene únicamente la configuración Laravel Vite con entradas `resources/css/app.css` y `resources/js/app.js`; no se encontraron `global['!']` ni identificadores `_0x...`.
- No se ejecutaron scripts de `package.json`, no se instalaron dependencias y no se modificó código de la aplicación.
- Rutas públicas observadas: siete GET de páginas y los POST `/contacto` y `/chatbot`. La ruta API `/api/user` está separada y requiere Sanctum.
- Los tamaños de recursos remotos se indican como **remoto / no medido**; no hay una copia local cuyo tamaño represente la descarga CDN.

## Resumen cuantitativo

| Métrica | Resultado |
|---|---:|
| Vistas Blade | 13 en total: 7 de navegación, 3 partials, 1 layout, 1 vista de prueba y 1 plantilla de correo |
| CSS en `public\css` | 27 archivos `.css`, 620,713 bytes = **606.2 KiB** |
| JS en `public\js` y `public\css` | 6 archivos, 16,947 bytes = **16.6 KiB**; `demo.js` está bajo `public\css` |
| CSS de nombre/extensión no estándar | `public\css\estilo.css#`, 13,606 bytes = **13.3 KiB** |
| Duplicación CSS estimada | **≈42.6 KiB** de texto de reglas idénticas repetido en las hojas no minificadas; estimación estática, no ahorro seguro |
| Duplicación textual en el conjunto CSS cargado por `/nosotros` | **≈0.66 KiB** según la misma heurística |
| Archivos sin referencias de aplicación comprobadas | 17 `.css`, 1 `.css#`, 2 `.js` y 1 `.mno`; **≈346.2 KiB** combinados |
| Dentro del total anterior, archivos no vendor/min y distintos de metadatos | **≈235.3 KiB** potenciales para revisión/movimiento a papelera; moverlos no reduce el espacio en disco |
| Paquete Font Awesome local sin referencia desde la aplicación | 1,627 archivos, 14,038,606 bytes = **≈13,709.6 KiB**; vendor, excluido del total anterior |

**Cómo interpretar las estimaciones:** las cifras de duplicación comparan texto de selector y declaraciones con un analizador estático sencillo; no resuelven completamente condiciones `@media`, especificidad, DOM ni el orden de cada ruta. No sumes el ahorro de duplicados y archivos sin uso: las categorías pueden solaparse. Las hojas `.min.css`, vendors y recursos remotos no se proponen para edición.

## 1. Mapa de carga de páginas de navegación

El orden es el orden en el documento renderizado. Cada ruta incluye los enlaces declarados en la vista y, al final, los dos enlaces CSS del partial `partials\chatbot.blade.php` (líneas 5–6), que se insertan en el cuerpo cuando se incluye el chatbot. `partials\footer.blade.php:86` aporta `header.js`. Los enlaces externos no tienen tamaño local medible.

| Ruta / vista | `<link rel="stylesheet">` en orden, con tamaño | `<script src>` en orden, con tamaño |
|---|---|---|
| `/` — `resources\views\navegacion\index.blade.php:11-17,248-255` | Google Fonts (remoto); Bootstrap 4.3.1 CDN (remoto); Font Awesome 5.15.4 CDN (remoto); `css\Nosotros\estilos.css` **53.5 KiB**; `css\sitio-comun.css` **3.5 KiB**; `css\engineering-system.css` **116.2 KiB**; `css\ib-flip.css` **8.9 KiB**; desde chatbot: Bootstrap Icons 1.11.3 CDN (remoto), `css\chatbot\estilos.css` **19.0 KiB** | desde footer: `js\header.js` **4.9 KiB**; jQuery 3.3.1 completo CDN (remoto); Popper 1.14.7 CDN (remoto); Bootstrap JS 4.3.1 CDN (remoto); `js\engineering-motion.js` **7.5 KiB**; `js\ib-flip.js` **0.7 KiB** |
| `/contacto` — `resources\views\navegacion\contacto.blade.php:23-66,1114-1476` | Bootstrap 4.3.1 CDN; Font Awesome 5.15.4 CDN; `css\Nosotros\estilos.css` **53.5 KiB**; `css\sitio-comun.css` **3.5 KiB**; Google Fonts CDN; `css\engineering-system.css` **116.2 KiB**; desde chatbot: Bootstrap Icons CDN; `css\chatbot\estilos.css` **19.0 KiB** | desde footer: `js\header.js` **4.9 KiB**; `js\engineering-motion.js` **7.5 KiB** |
| `/diferencia` — `resources\views\navegacion\diferencia.blade.php:20-55,669-1037` | Bootstrap 4.3.1 CDN; Font Awesome 5.15.4 CDN; `css\Nosotros\estilos.css` **53.5 KiB**; `css\sitio-comun.css` **3.5 KiB**; Google Fonts CDN; `css\engineering-system.css` **116.2 KiB**; desde chatbot: Bootstrap Icons CDN; `css\chatbot\estilos.css` **19.0 KiB** | desde footer: `js\header.js` **4.9 KiB**; `js\engineering-motion.js` **7.5 KiB** |
| `/metodologia` — `resources\views\navegacion\metodologia.blade.php:20-54,912-1099` | Bootstrap 4.3.1 CDN; Font Awesome 5.15.4 CDN; `css\Nosotros\estilos.css` **53.5 KiB**; `css\sitio-comun.css` **3.5 KiB**; Google Fonts CDN; `css\engineering-system.css` **116.2 KiB**; desde chatbot: Bootstrap Icons CDN; `css\chatbot\estilos.css` **19.0 KiB** | desde footer: `js\header.js` **4.9 KiB**; `js\engineering-motion.js` **7.5 KiB** |
| `/nosotros` — `resources\views\navegacion\nosotros.blade.php:14-52,665-944` | Bootstrap 4.3.1 CDN; Font Awesome 5.15.4 CDN; `css\Nosotros\estilos.css` **53.5 KiB**; `css\sitio-comun.css` **3.5 KiB**; Google Fonts CDN; `css\engineering-system.css` **116.2 KiB**; `css\nosotros-secciones\estilos.css` **10.9 KiB**; `css\ib-esencia.css` **16.0 KiB**; desde chatbot: Bootstrap Icons CDN; `css\chatbot\estilos.css` **19.0 KiB** | desde footer: `js\header.js` **4.9 KiB**; `js\engineering-motion.js` **7.5 KiB**; `js\ib-esencia.js` **0.9 KiB** |
| `/servicios` — `resources\views\navegacion\servicios.blade.php:13-55,397-479` | Bootstrap 4.3.1 CDN; Font Awesome 5.15.4 CDN; `css\Nosotros\estilos.css` **53.5 KiB**; `css\sitio-comun.css` **3.5 KiB**; Google Fonts CDN; `css\engineering-system.css` **116.2 KiB**; desde chatbot: Bootstrap Icons CDN; `css\chatbot\estilos.css` **19.0 KiB** | desde footer: `js\header.js` **4.9 KiB**; `js\engineering-motion.js` **7.5 KiB** |
| `/serviciodi` — `resources\views\navegacion\serviciosdi.blade.php:11-28,408-418` | Bootstrap 4.3.1 CDN; Font Awesome 5.15.4 CDN; `css\Nosotros\estilos.css` **53.5 KiB**; `css\sitio-comun.css` **3.5 KiB**; `css\Serviciodi\estilo.css` **15.0 KiB**; Google Fonts CDN; `css\engineering-system.css` **116.2 KiB**; desde chatbot: Bootstrap Icons CDN; `css\chatbot\estilos.css` **19.0 KiB** | desde footer: `js\header.js` **4.9 KiB**; jQuery 3.3.1 slim CDN; Popper 1.14.7 CDN; Bootstrap JS 4.3.1 CDN; `js\engineering-motion.js` **7.5 KiB** |

### Recursos de los partials compartidos

| Partial | Enlaces / scripts que aporta |
|---|---|
| `partials\header.blade.php` (**5.4 KiB**) | No agrega `<link>` ni `<script src>`; aporta el marcado del header y sus íconos. |
| `partials\chatbot.blade.php` (**17.1 KiB**) | En ese orden: Bootstrap Icons CDN 1.11.3 (remoto); `css\chatbot\estilos.css` (**19.0 KiB**). Añade un `<script>` inline de **12,185 B**, no un `script src`. |
| `partials\footer.blade.php` (**4.2 KiB**) | No agrega CSS; al final del partial carga `js\header.js` (**4.9 KiB**). |

### Layout separado de las rutas actuales

`resources\views\layouts\app.blade.php` (**6.1 KiB**) no es extendido por ninguna de las siete vistas de navegación. Si se usa por otra ruta no detectada, carga, en orden, el script externo de Google Analytics `googletagmanager.com/gtag/js?id=UA-59801623-1` (remoto), Bootstrap CSS 4.3.1 CDN, Font Awesome 5.10.1 CDN, AOS 2.3.1 CDN y `css\ibcorpstyle.css` (**25.7 KiB**); después carga jQuery slim 3.3.1, Popper 1.14.7, Bootstrap JS 4.3.1 y AOS JS. No se cuenta como carga de las rutas de navegación actuales.

## 2. Archivos sin referencias, dependencias locales e íconos

### Sin referencias desde las vistas/rutas/código del frontend inspeccionado

Las búsquedas de rutas de asset, `@import`, `url()`, `src` y `href` no encontraron referencias de aplicación a estos archivos:

| Archivo | Tamaño |
|---|---:|
| `public\css\bootstrap.min.css` | 110.8 KiB |
| `public\css\demo.css` | 6.4 KiB |
| `public\css\demo.js` | 1.0 KiB |
| `public\css\estilo.css` | 13.2 KiB |
| `public\css\estilo.css#` | 13.3 KiB |
| `public\css\estilos_inbiomedic.css` | 31.7 KiB |
| `public\css\hover-movil.css` | 5.5 KiB |
| `public\js\hover-movil.js` | 1.6 KiB |
| `public\css\index-mejoras.css` | 5.6 KiB |
| `public\css\jquery.megamenu.css` | 1.7 KiB |
| `public\css\jquery.ui.all.css` | 18.9 KiB |
| `public\css\lazy-load.css` | 2.0 KiB |
| `public\css\registrarcv.css` | 4.5 KiB |
| `public\css\slider.css` | 2.0 KiB |
| `public\css\style.css` | 25.9 KiB |
| `public\css\Contacto\estilo.css` | 20.9 KiB |
| `public\css\Diferencia\estilo.css` | 22.4 KiB |
| `public\css\Metodologia\estilos.css` | 42.9 KiB |
| `public\css\Servicios\estilo.css` | 15.4 KiB |
| `public\css\prueba\prueba.css` | 0 KiB |
| `public\css\_notes\style.css.mno` | 0.4 KiB, metadata de Dreamweaver; no es una hoja CSS servida |

**Matices de seguridad antes de mover cualquier elemento:**

- `public\css\bootstrap.min.css` declara Bootstrap v3.3.1 en su encabezado; es vendor/minificado y no debe editarse ni moverse bajo las reglas actuales. Las vistas usan el CDN Bootstrap 4.3.1.
- `public\css\style.css` no tiene consumidor activo, pero contiene `@import url(normalize.css)` en la línea 1. `normalize.css` no es un archivo de cero referencias: es dependencia de esa hoja antigua. Si se autoriza retirarlos, comprobar/mover primero `style.css` y volver a verificar la referencia antes de considerar `normalize.css`.
- `public\css\estilo.css#` tiene extensión no estándar y no aparece en referencias; su nombre/tipo inusual merece revisión antes de moverlo.
- `public\favicon.ico` mide 0 bytes. No se encontró `<link rel="icon">`, pero los navegadores pueden solicitar `/favicon.ico` por convención; no es seguro tratarlo como un archivo sin uso.
- `public\css\ibcorpstyle.css` sí está enlazado desde `layouts\app.blade.php`; se considera **layout huérfano de las rutas actuales**, no archivo de cero referencias.
- La carpeta `public\fontawesome-5.10.1` contiene 1,627 archivos (~13.4 MiB) y no se encontró una referencia local desde vistas, CSS o JS de la aplicación. Las páginas usan Font Awesome por CDN. Es vendor: no tocar ni mover en esta limpieza.

### Font Awesome realmente presente en las vistas Blade

Se encontraron **65 nombres de ícono únicos** (el modificador `fa-lg` no cuenta como ícono):

- Solid: `fa-arrow-right`, `fa-arrows-alt`, `fa-at`, `fa-award`, `fa-bars`, `fa-bolt`, `fa-briefcase`, `fa-building`, `fa-calendar-check`, `fa-chart-line`, `fa-check`, `fa-check-circle`, `fa-chess-king`, `fa-chess-knight`, `fa-clock`, `fa-cogs`, `fa-comment-alt`, `fa-crosshairs`, `fa-envelope`, `fa-exclamation-circle`, `fa-exclamation-triangle`, `fa-external-link-alt`, `fa-eye`, `fa-file-invoice`, `fa-gas-pump`, `fa-gem`, `fa-globe`, `fa-hand-pointer`, `fa-handshake`, `fa-hard-hat`, `fa-headset`, `fa-history`, `fa-home`, `fa-industry`, `fa-info-circle`, `fa-landmark`, `fa-layer-group`, `fa-map-marker-alt`, `fa-microchip`, `fa-minus`, `fa-mobile-alt`, `fa-paper-plane`, `fa-phone`, `fa-phone-alt`, `fa-plus-circle`, `fa-project-diagram`, `fa-route`, `fa-search`, `fa-search-dollar`, `fa-shield-alt`, `fa-sitemap`, `fa-star`, `fa-sync-alt`, `fa-times`, `fa-user`, `fa-user-check`, `fa-user-tie`, `fa-users`, `fa-users-cog`.
- Regular: `fa-hand-paper`, `fa-lightbulb`.
- Brands: `fa-facebook-f`, `fa-linkedin-in`, `fa-twitter`, `fa-whatsapp`.

La dependencia activa es Font Awesome **5.15.4 CDN** en las siete vistas. Font Awesome **5.10.1 CDN** aparece únicamente en el layout no extendido. Las clases de iconos no justifican por sí solas conservar una copia local completa, pero la carpeta local es vendor y queda fuera de cualquier movimiento.

**Evidencia principal:** búsquedas `rg -n` de `asset(...)`, `<link>`, `<script src>`, `@import`, `url()` y clases `fas|far|fab|fa-*` sobre `resources\views`, `public\css` y `public\js`; búsqueda de los nombres específicos `demo.css`, `registrarcv.css`, `estilo.css#`, `fontawesome-5.10.1`, etc. La lista anterior distingue la ruta local de CDN con el mismo basename.

## 3. Bloques `<style>` y `<script>` inline

El tamaño es el del contenido entre etiquetas, en bytes. No se encontraron bloques `<style>` dentro de las siete vistas de navegación. Ningún bloque inline dio un hash idéntico a otro bloque inline ni a un archivo CSS/JS externo. Los scripts de navegación comparten patrones de menú flotante, pero no son duplicados exactos.

| Vista | Tipo / línea inicial | Tamaño | Duplicación / observación |
|---|---|---:|---|
| `emails\message-recive.blade.php:8` | `<style>` | 1,120 B | Estilos autocontenidos de correo; no se repiten como bloque externo |
| `layouts\app.blade.php:11` | `<script>` Google Analytics | 192 B | Único |
| `layouts\app.blade.php:26` | `<style>` | 461 B | Reglas del navbar/logo; no encontré el mismo bloque en CSS externo |
| `layouts\app.blade.php:117` | `<script>` `AOS.init()` | 23 B | Único; el layout no está extendido por las páginas actuales |
| `layouts\app.blade.php:121` | `<script>` `SoloNumeros` | 241 B | Único; el layout no está extendido por las páginas actuales |
| `prueba.blade.php:10` | `<script>` alerta de sesión | 46 B | Vista sin ruta |
| `partials\chatbot.blade.php:168` | `<script>` | 12,185 B | Un solo bloque, compartido por inclusión en las siete páginas |
| `navegacion\contacto.blade.php:1132` | `<script>` | 10,241 B | Menú flotante / interacciones particulares |
| `navegacion\diferencia.blade.php:688` | `<script>` | 9,864 B | Menú flotante y comportamiento propio |
| `navegacion\metodologia.blade.php:931` | `<script>` | 6,532 B | Menú flotante propio |
| `navegacion\nosotros.blade.php:729` | `<script>` | 1,349 B | Modal de infografía |
| `navegacion\nosotros.blade.php:773` | `<script>` | 5,919 B | Menú flotante propio |
| `navegacion\servicios.blade.php:413` | `<script>` | 2,573 B | Efectos táctiles de tarjetas |
| `navegacion\servicios.blade.php:479` | `<script>` | 7,546 B | Menú flotante propio |

Los cinco scripts de menú flotante comparten estructura/comportamiento, pero cambian IDs, clases y detalles por página; no extraerlos ni unificarlos sin verificar equivalencia y línea base. `SoloNumeros` y AOS no se repiten en las vistas de navegación.

## 4. CSS duplicado, cascada y colores

### Reglas duplicadas y selectores repetidos

- Estimación estática en CSS no minificado: **242 grupos** de selector + declaraciones iguales en más de un punto; el texto repetido adicional calculado es **43,641 bytes (~42.6 KiB)**. Es un techo orientativo: el cálculo no prueba que cada copia sea prescindible ni evalúa correctamente cada contexto `@media`.
- Ejemplos:
  - `public\css\Metodologia\estilos.css`, `public\css\Nosotros\estilos.css` e `ibcorpstyle.css` repiten reglas de header como `.ibg-mobile-menu`, `.ibg-mobile-btn` y `.carousel-custom-indicators .carousel-bar`.
  - `public\css\estilo.css` y `public\css\Servicios\estilo.css` contienen bloques antiguos repetidos, por ejemplo `.contenedor4 .parrafo` (líneas aproximadas 479 y 464, respectivamente). Ambos archivos carecen de carga en las vistas actuales.
- Selectores con varias definiciones dentro de un mismo archivo, incluyendo valores diferentes:
  - `engineering-system.css`: `html` (2), `body` (4), `.ibg-header` (4), `.hero-section-modern` (3), `.hero-container-modern` (3), `.home-capability-card` y `.esencia-card` (varias definiciones).
  - `Nosotros\estilos.css`: header y reglas responsive de esencia, además de muchas definiciones en media queries.
- Parte de esas repeticiones son overrides intencionales y responsive, no una prueba de regla muerta. En el conjunto de CSS cargado por `/nosotros`, la repetición textual exacta estimada fue **0.66 KiB**; el valor real que podría quitarse requiere cotejar DOM y cascada.

### Overrides confirmados / riesgo de cascada

- `Nosotros\estilos.css:1261-1334` define tarjetas `.esencia-card` con estilo base anterior. `engineering-system.css:945-948,1149-1153` vuelve a definirlas. `ib-esencia.css:118-183`, cargado después de `engineering-system.css` en `nosotros.blade.php:52`, aporta las tarjetas pastel y los estilos nuevos del fondo SVG. La regla final es intencional y debe conservarse. Hay superposición; no se halló una justificación para borrar a ciegas los bloques previos que también pueden afectar otras secciones.
- `engineering-system.css` combina reglas base y patches sucesivos; su bloque `HEADER "PÍLDORA" TRANSPARENTE` comienza en la línea 1355. Es el header intencional indicado y contiene overrides de cascada con `!important`.
- `Nosotros\estilos.css:119,135` define el header base; `engineering-system.css:50,280,905` y el bloque final desde 1355 vuelven a afectarlo. Otros bloques `.ibg-header` existen en `ibcorpstyle.css:106,122` y `Metodologia\estilos.css:132,148`, que no participan en el conjunto actual de las páginas de navegación.
- **No se debe eliminar ni normalizar `!important`**: algunas de estas reglas deciden el header, diseño responsive y estilos compartidos.

### Variables y valores cercanos, pero distintos

- `engineering-system.css:3-7` define `--ib-blue: #193e62`, `--ib-red: #d92535` y `--ib-text: #17283b`.
- `ib-esencia.css:3-22` vuelve a definir en `:root` esas variables como `--ib-blue: #1b3a6b`, `--ib-red: #d62530` y `--ib-text: #081525`. Como se carga después en `/nosotros`, la redefinición afecta el ámbito global de esa página, no solo el bloque de esencia.
- En las hojas heredadas aparecen además azules `#0073bb`, `#0077b6`, `#0085b0` y `#0284c7`, y rojos como `#e5383b`. No unificar tonos: hacerlo puede cambiar visualmente el sitio.

## 5. Librerías y versiones

| Librería | Versiones/copias encontradas | Uso observado por las páginas |
|---|---|---|
| Bootstrap CSS | CDN 4.3.1; copia local `public\css\bootstrap.min.css` v3.3.1 | Todas las vistas de navegación enlazan el CDN 4.3.1. La copia local no tiene referencia local y es vendor/minificada. |
| Bootstrap JS | CDN 4.3.1 | Cargado en `/` y `/serviciodi`; también en el layout huérfano. No aparece en las otras cinco páginas. |
| jQuery | CDN 3.3.1 completo; CDN 3.3.1 slim | `/` usa el completo; `/serviciodi` usa slim; el layout huérfano usa slim. No se encontró una vista de navegación que cargue ambas variantes en la misma página. |
| Popper | CDN 1.14.7 | `/` y `/serviciodi`; también en el layout huérfano. |
| Font Awesome | CDN 5.15.4; CDN 5.10.1 en layout; paquete local `fontawesome-5.10.1` | Las siete páginas enlazan 5.15.4. El CDN 5.10.1 está en layout huérfano; el paquete local no tiene enlace desde la aplicación. |
| Bootstrap Icons | CDN 1.11.3 | Una sola inclusión desde `partials\chatbot.blade.php`, efectiva en las siete páginas. |
| AOS | CDN 2.3.1 | Solo el layout no extendido; no se encontró carga activa en las siete vistas de navegación. |

No se ejecutó el navegador ni se midió el tamaño transferido de CDN; la comprobación de uso se limita a inclusiones, atributos y clases en el código.

## 6. Blade, rutas y código posiblemente huérfano

- `routes\web.php:18-90` mapea las siete vistas de navegación: `index`, `nosotros`, `servicios`, `metodologia`, `diferencia`, `contacto` y `serviciosdi`.
- `partials\header.blade.php`, `partials\footer.blade.php` y `partials\chatbot.blade.php` se incluyen desde las siete vistas. No se encontró un partial sin inclusión.
- `resources\views\prueba.blade.php` no aparece como vista servida en `routes\web.php` ni como partial; es candidata huérfana, aunque contiene un formulario y alerta de prueba. **No borrar sin aprobación.**
- `resources\views\layouts\app.blade.php` no es extendido por las vistas de navegación inspeccionadas. Sus recursos no se cuentan como cargados por esas rutas; puede conservarse para consumidores fuera del conjunto inspeccionado.
- `resources\views\emails\message-recive.blade.php` sí se usa desde `app\Mail\MessageRecive.php:35`; no es código muerto.
- No se encontraron bloques Blade comentados mayores de 500 bytes. Hay comentarios HTML de sección largos; el mayor observado en `diferencia.blade.php:68` es una etiqueta/comentario del menú flotante, no un bloque de código deshabilitado.
- Header, footer y chatbot ya están en partials compartidos. Las implementaciones de menú flotante dentro de varias vistas podrían revisarse para reutilización, pero tienen IDs, clases y comportamiento propios.

## 7. NO TOCAR: clases dinámicas, librerías y cambios intencionales

Los siguientes nombres son contrato con JS; no renombrarlos ni eliminar sus reglas sin rastrear cada uso:

- `public\js\header.js`: IDs `ibgHeader`, `mobileMenuBtn`, `mobileMenu`, `mobileCloseBtn`, `mobileOverlay`; clases `.show` y `.shrink`, entre otras.
- `public\js\engineering-motion.js`: `home-title`, `.hero-highlight`, `.btn-reactive-glow`, `.btn-modern-secondary`, clases `typewriter-*`, `.is-visible`, `.ib-motion` y `.engineering-progress`.
- El mismo JS genera la lista `revealTargets`, incluidos `.hero-content-modern > p`, `.hero-buttons-modern`, `.hero-kpis-modern .kpi-item`, `.esencia-card`, `.service-card`, `.diff-card`, `.method-card`, `.contact-container-card` y `.sd-service-box`. No borrar estos selectores por no verlos en el markup inicial: se usan para revelar elementos al hacer scroll.
- `public\js\ib-flip.js` y `ib-flip.css`: `.ib-flip-card`, `.ib-flip-inner`, caras front/back y `.is-flipped`.
- `public\js\ib-esencia.js` y `ib-esencia.css`: `.esencia-card` y clase `js`; conservar las tarjetas pastel y el fondo SVG de `nosotros.blade.php`.
- Scripts inline de páginas: IDs y estados de navegación flotante (`floatingNav*`, `nosotrosFloatingNav*`, `serviciosFloatingNav*`; `.open`, `.is-open`, `.dragging`), modal de Nosotros, carrusel de clientes y estados táctiles.
- `partials\chatbot.blade.php`: IDs `chatbot`, `chatbot-boton`, `chatbot-cerrar`, `chatbot-form`, `chatbot-input`, `chatbot-mensajes`, `chatbot-sugerencias`, `chatbot-saludo`, `saludo-cerrar` y `chatbot-escribiendo`; estados `.abierto`, `.saludando`, `.visible`; clases generadas `mensaje-fila`, `bot-fila`, `usuario-fila`, `mensaje-avatar`, `mensaje-contenido`, `mensaje-hora` y `.mensaje ${tipo}`. Hay clases construidas dinámicamente mediante concatenación.
- Selectores de Bootstrap, Font Awesome, Bootstrap Icons y AOS son contratos de librería.
- Reglas `.ibg-header` distribuidas entre hojas con overrides y `!important`: **riesgo ALTO**. En especial, conservar íntegro el bloque de header píldora de `engineering-system.css:1355-1474`.
- También conservar el hero con imagen, `.ib-btn-cta`, las tarjetas de capacidades con volteo y los archivos intencionales `ib-flip.css`, `ib-flip.js`, `ib-esencia.css`, `ib-esencia.js`.

`hover-movil.css` y `hover-movil.js` no aparecen enlazados por las páginas actuales; eso no autoriza a eliminar selectores o clases por nombre antes de confirmar que no haya consumidores externos.

## 8. Backend (solo reporte)

- Controladores de aplicación:
  - `EnvioController::store` está asociado a `POST /contacto` en `routes\web.php:72`.
  - `ChatbotController::chat` está asociado a `POST /chatbot` en `routes\web.php:89`.
  - `Controller` es la clase base heredada; no se encontró otro controlador de aplicación sin referencia a ruta.
- `POST /contacto`: `resources\views\navegacion\contacto.blade.php:497` incluye `@csrf`; el middleware `web` incorpora `VerifyCsrfToken` (`app\Http\Kernel.php:34-41`). `EnvioController.php:23-35` valida campos y longitudes. No se encontró captcha, honeypot ni middleware/configuración de límite de peticiones para esta ruta.
- `POST /chatbot`: `ChatbotController.php:13-15` valida el mensaje y limita su longitud a 2,000 caracteres. La ruta usa el grupo `web`, por lo que tiene protección CSRF, pero no se encontró captcha, honeypot ni límite de peticiones. El controlador llama a un proveedor externo; la ausencia de rate limit deja riesgo de abuso/coste.
- `RouteServiceProvider.php:27-29` limita el grupo `api` a 60 peticiones por minuto; `routes\web.php` se registra bajo `web`, no `api`. Ese límite no protege `/contacto` ni `/chatbot`.
- `routes\api.php:17` conserva la ruta scaffold `/api/user`, protegida por `auth:sanctum`; no se halló consumidor frontend en las vistas inspeccionadas. Mantenerla hasta confirmar si clientes externos la usan.

## Hallazgos

| ID | Tipo | Ubicación (archivo:líneas) | Evidencia (búsqueda y resultado) | Riesgo | Acción propuesta | Ahorro estimado |
|---|---|---|---|---|---|---:|
| H01 | Assets sin referencia | Archivos enumerados en §2; `style.css:1` importa `normalize.css` | `rg -n` sobre `resources\views`, `public\css`, `public\js`, `routes`, `app` para paths `asset`, `href`, `src`, `@import` y `url()`; 17 `.css`, `estilo.css#`, 2 `.js` y `.mno` sin consumidor. `style.css` no tiene consumidor, pero contiene un `@import` saliente. | MEDIO | Tras aprobación, mover a `_papelera` primero solo los candidatos no vendor; revalidar referencias al mover dependencias. Excluir vendor/min y `favicon.ico`. | Hasta **346.2 KiB** brutos; **≈235.3 KiB** si se excluyen Bootstrap min/vendor y se incluyen `.css#`/metadata |
| H02 | CSS idéntico entre archivos | `public\css\estilo.css:479+`; `Servicios\estilo.css:464+`; `Metodologia\estilos.css:300+`; `Nosotros\estilos.css:287+`; `ibcorpstyle.css:277+` | Parser de reglas CSS sobre `public\css\**\*.css` no minificados; 242 grupos de reglas repetidas, estimación 43,641 B. Ejemplos: `.contenedor4 .parrafo`, `.ibg-mobile-menu`, `.carousel-custom-indicators .carousel-bar`. | MEDIO | Primero sacar/aislar hojas sin carga; después deduplicar solo reglas exactas y conservando orden de carga y contexto `@media`. | **≈42.6 KiB** de texto repetido estimado global; ahorro activo comprobable mucho menor |
| H03 | Selectores re-definidos / overrides | `engineering-system.css:50,280,905,1355-1520`; `Nosotros\estilos.css:119,135,2070,2282,2588` | `rg -n "\.ibg-header|#ibgHeader"` y conteo por selector; varios bloques por hoja, incluyendo overrides `!important` y el bloque píldora. | ALTO | No tocar en la limpieza aprobada salvo autorización específica y comparación visual por viewport. | 0 KiB aprobado |
| H04 | Cascada de Nuestra esencia | `Nosotros\estilos.css:1261-1334`; `engineering-system.css:816-836,945-948,1140-1176`; `ib-esencia.css:3-22,118-304`; `nosotros.blade.php:51-52,323+` | Búsqueda `.esencia-card` muestra capas sucesivas; `ib-esencia.css` va después de `engineering-system.css` y define las tarjetas pastel/SVG. | ALTO | Preservar el bloque nuevo intencional; no borrar reglas anteriores hasta comprobar todas las secciones consumidoras. | 0 KiB aprobado |
| H05 | Variables/colores próximos y variables globales redefinidas | `engineering-system.css:1-7`; `ib-esencia.css:3-22`; hojas heredadas | `rg -n "(:root|--ib-blue:|--ib-red:|--ib-text:|#0077b6|#0073bb|#0085b0|#0284c7)" public\css`; valores distintos para `--ib-blue`, `--ib-red`, `--ib-text` y varios azules. | MEDIO | Documentar tokens; no consolidar colores en esta fase porque puede cambiar la apariencia, incluso fuera de la sección de esencia. | 0 KiB |
| H06 | Librerías duplicadas/versiones antiguas | `public\css\bootstrap.min.css:2`; vistas de navegación citadas en §1; `layouts\app.blade.php:19-23,112-116` | `rg -n "(bootstrap|jquery|fontawesome|bootstrap-icons|aos@)" resources\views public\css public\js`; Bootstrap local 3.3.1 vs CDN 4.3.1, FA local/CDN 5.10.1 vs CDN 5.15.4, variantes jQuery, AOS solo layout. | MEDIO | No editar vendor/min. Confirmar consumidores antes de retirar una versión; CDN remoto no tiene tamaño local comparable. | Bootstrap local **110.8 KiB**; FA local **≈13,709.6 KiB**, ambos diferidos por reglas vendor |
| H07 | Vistas/layout potencialmente huérfanos | `routes\web.php:18-90`; `prueba.blade.php:1-14`; `layouts\app.blade.php:1-128`; `MessageRecive.php:35` | `rg -n "Route::(get|post)|return view\\('navegacion|@extends|view\\('emails.message-recive'\\)" routes resources\views app`; siete vistas enlazadas; no `@extends('layouts.app')`; email sí referenciado. | BAJO | Mantener parciales y plantilla email; revisar `prueba` y layout con el responsable antes de archivar. | Hasta **≈6.6 KiB** de Blade si se confirmara el abandono; CSS del layout aparte |
| H08 | Scripts inline parecidos, no idénticos | `contacto.blade.php:1132`; `diferencia.blade.php:688`; `metodologia.blade.php:931`; `nosotros.blade.php:729,773`; `servicios.blade.php:413,479` | Extracción de bloques `<script>` y comparación de hashes normalizados: ningún bloque idéntico; los cinco menús flotantes comparten patrones y suman código distinto. | MEDIO | Evaluar reutilización solo después de mapear IDs/clases particulares y conservar el orden exacto. No se confirma ahorro eliminando duplicados. | **0 KiB** de duplicado exacto confirmado |
| H09 | Protección anti-spam/rate limit | `routes\web.php:72,89`; `EnvioController.php:23-35`; `ChatbotController.php:13-15`; `Kernel.php:34-51`; `RouteServiceProvider.php:27-35` | `rg -n "(throttle|RateLimiter|captcha|honeypot|spam|perMinute)" routes app`; límite de 60/min solo en grupo `api`; no throttle/captcha/honeypot en web. | ALTO para abuso del chatbot | Solo reportado; añadir protección sería un cambio de comportamiento/backend y queda fuera de esta limpieza. | 0 KiB |
| H10 | Font Awesome local no consumido | `public\fontawesome-5.10.1\**`; vistas `partials\header`, `partials\footer`, chatbot y navegación | Búsqueda de `fontawesome-5.10.1`/paths locales en vistas y frontend: sin enlace local; clases `fa-*` sí se encuentran y se sirven mediante CDN 5.15.4. | MEDIO | No mover vendor ni fuentes. Registrar que la aplicación usa 65 clases/iconos y revisar el paquete aparte, con aprobación expresa. | **≈13,709.6 KiB** potenciales, no autorizable por regla vendor |

## Listas de actuación

### Seguro de mover a `_papelera` (no borrar en esta fase)

Solo después de la aprobación de H01 y de repetir las búsquedas en el momento de mover:

- `public\css\demo.css`, `public\css\demo.js`, `public\css\estilo.css`, `public\css\estilo.css#`, `public\css\estilos_inbiomedic.css`, `public\css\hover-movil.css`, `public\js\hover-movil.js`, `public\css\index-mejoras.css`, `public\css\jquery.megamenu.css`, `public\css\jquery.ui.all.css`, `public\css\lazy-load.css`, `public\css\registrarcv.css`, `public\css\slider.css`, `public\css\style.css`, `public\css\Contacto\estilo.css`, `public\css\Diferencia\estilo.css`, `public\css\Metodologia\estilos.css`, `public\css\Servicios\estilo.css` y `public\css\prueba\prueba.css`.
- `public\css\_notes\style.css.mno` no se carga como asset; revisar si el equipo aún necesita los metadatos de Dreamweaver antes de moverlo.
- `normalize.css` no está en esta lista: primero resolver su `@import` desde `style.css`.

### Fusionable con cuidado

- Reglas exactas repetidas entre las hojas heredadas señaladas en H02, una vez comprobado qué hojas permanecen activas.
- Overrides repetidos de secciones dentro de `engineering-system.css`; respetar el orden y las media queries.
- Scripts de menú flotante entre vistas: similitud funcional, no identidad textual; un cambio requiere conservar IDs/estados por página.
- `layouts\app.blade.php` y sus dependencias: solo si se confirma que no hay consumidor fuera de las rutas inspeccionadas.
- `style.css` y su dependencia `normalize.css`: tratar como pareja y revalidar referencias.

### NO TOCAR

- Header píldora translúcida de `engineering-system.css` (bloque desde línea 1355), hero con fondo de imagen, `.ib-btn-cta`, tarjetas de capacidades con volteo y archivos `ib-flip.css/js`.
- Sección “Nuestra esencia” de `nosotros.blade.php`, su SVG y tarjetas pastel; `ib-esencia.css/js`.
- Reglas `.ibg-header` y sus `!important`; selectores/clases/IDs usados dinámicamente por JS; selectores de Bootstrap, Font Awesome, Bootstrap Icons y AOS.
- Archivos `.min.css`, vendors, webfonts Font Awesome y `favicon.ico` vacío.
- Textos, imágenes, rutas, colores y estilos visibles de cualquier página.

## Plan de limpieza propuesto (menor a mayor riesgo)

La Fase B debe empezar con las capturas de línea base indicadas por el usuario, antes de cualquier movimiento. Agrupar cambios y hacer una captura/inspección después de cada grupo:

1. **Commit 1 — `chore: move confirmed unused non-vendor assets to _papelera`**: solo archivos autorizados de H01, sin vendor/min, sin favicon y después de revalidar las dependencias `style.css`/`normalize.css`.
2. **Commit 2 — `style: remove exact duplicates from approved legacy files`**: únicamente reglas idénticas dentro de archivos autorizados que ya no se cargan; no editar `.min.css` ni vendor.
3. **Commit 3 — `style: consolidate repeated active CSS rules`**: solo duplicados verificados en hojas cargadas; preservar cascada por vista, media queries y todo `!important`. No incluir H03/H04 sin autorización explícita.
4. **Commit 4 — `refactor: extract approved repeated inline behavior`**: condicional; la auditoría no halló bloques inline idénticos, así que no hay trabajo confirmado en este grupo. No extraer scripts solo por similitud.
5. **H03/H04 y variables de H05 quedan pendientes de riesgo**: no se recomiendan para la limpieza actual. Si se autorizan por separado, requieren capturas completas y validación específica; revertir el grupo si cambia el diseño o aparecen errores.

**Bloqueo de ejecución futura:** el contexto actual indica que la carpeta no se reconoce como un repositorio Git. Si se confirma antes de Fase B, no se podrán cumplir commits ni reversión por commit hasta recuperar el repositorio; no inicializar Git ni crear commits como parte de esta auditoría.

---

**Fase A terminada.** Al cierre de esta auditoría todavía no se había ejecutado la Fase B ni se habían tomado capturas.

**Estado posterior:** la Fase B autorizada se documenta en [limpieza.md](./limpieza.md), incluidas las capturas de línea base y los archivos archivados.
