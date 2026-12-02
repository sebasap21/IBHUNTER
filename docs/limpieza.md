# Limpieza — Fase B

**Alcance autorizado:** H01–H10.  
**Ejecución:** se archivaron los candidatos comprobados de H01 y la vista sin ruta de H07. No se eliminaron archivos.  
**Git:** esta carpeta no es un repositorio; el usuario autorizó expresamente continuar sin commits. Los archivos movidos se conservaron en `_papelera/` para poder restaurarlos manualmente.

## Resumen

- Se movieron **20 archivos** (19 assets y 1 vista de prueba), total **241,058 bytes = 235.4 KiB**.
- La carpeta `public/` reduce su huella CSS/JS en **240,582 bytes = 234.9 KiB**. El espacio total del proyecto no disminuye porque los originales están conservados en `_papelera/`.
- No se modificaron hojas CSS, scripts activos, rutas, controladores ni contenido visible de las páginas.
- Se capturaron las siete rutas GET en ambos tamaños antes y después del grupo de archivo.

## Archivos movidos a `_papelera/`

Se preservó la ruta original debajo de `_papelera/`.

| Origen | Destino | Bytes |
|---|---|---:|
| `public/css/demo.css` | `_papelera/public/css/demo.css` | 6,590 |
| `public/css/demo.js` | `_papelera/public/css/demo.js` | 996 |
| `public/css/estilo.css` | `_papelera/public/css/estilo.css` | 13,497 |
| `public/css/estilo.css#` | `_papelera/public/css/estilo.css#` | 13,606 |
| `public/css/estilos_inbiomedic.css` | `_papelera/public/css/estilos_inbiomedic.css` | 32,501 |
| `public/css/hover-movil.css` | `_papelera/public/css/hover-movil.css` | 5,649 |
| `public/css/index-mejoras.css` | `_papelera/public/css/index-mejoras.css` | 5,705 |
| `public/css/jquery.megamenu.css` | `_papelera/public/css/jquery.megamenu.css` | 1,732 |
| `public/css/jquery.ui.all.css` | `_papelera/public/css/jquery.ui.all.css` | 19,365 |
| `public/css/lazy-load.css` | `_papelera/public/css/lazy-load.css` | 2,011 |
| `public/css/registrarcv.css` | `_papelera/public/css/registrarcv.css` | 4,649 |
| `public/css/slider.css` | `_papelera/public/css/slider.css` | 2,055 |
| `public/css/style.css` | `_papelera/public/css/style.css` | 26,512 |
| `public/css/Contacto/estilo.css` | `_papelera/public/css/Contacto/estilo.css` | 21,443 |
| `public/css/Diferencia/estilo.css` | `_papelera/public/css/Diferencia/estilo.css` | 22,899 |
| `public/css/Metodologia/estilos.css` | `_papelera/public/css/Metodologia/estilos.css` | 43,927 |
| `public/css/Servicios/estilo.css` | `_papelera/public/css/Servicios/estilo.css` | 15,780 |
| `public/css/prueba/prueba.css` | `_papelera/public/css/prueba/prueba.css` | 0 |
| `public/js/hover-movil.js` | `_papelera/public/js/hover-movil.js` | 1,665 |
| `resources/views/prueba.blade.php` | `_papelera/resources/views/prueba.blade.php` | 476 |

`resources/views/prueba.blade.php` no tiene ruta ni inclusión encontrada en `routes/`, `resources/views/` o `app/`. Se dejó `resources/views/layouts/app.blade.php` en su sitio por si existe un consumidor externo a las vistas revisadas.

## Tamaños antes y después

Los valores usan KiB (1 KiB = 1,024 bytes). El CSS de extensión no estándar `estilo.css#` se muestra separado.

| Inventario bajo `public/` | Antes | Después |
|---|---:|---:|
| Hojas `.css` | 27 archivos, 620,713 B (**606.2 KiB**) | 11 archivos, 396,398 B (**387.1 KiB**) |
| `estilo.css#` | 1 archivo, 13,606 B (**13.3 KiB**) | 0 |
| JS (`public/js/` y JS bajo `public/css/`) | 6 archivos, 16,947 B (**16.6 KiB**) | 4 archivos, 14,286 B (**14.0 KiB**) |
| CSS-like + JS | 651,266 B (**636.0 KiB**) | 410,684 B (**401.1 KiB**) |

La carpeta `_papelera/` recibió 17 archivos CSS-like (**237,921 B / 232.3 KiB**), 2 JS (**2,661 B / 2.6 KiB**) y la vista Blade (**476 B / 0.5 KiB**). No hay ahorro en espacio total mientras se conserven allí.

## Capturas antes y después

Todas son capturas de página completa, a 1440 × 900 y 390 × 844. El registro de consola y red está en [baseline/registro.md](baseline/registro.md).

| Ruta | Antes 1440 | Antes 390 | Después 1440 | Después 390 |
|---|---|---|---|---|
| `/` | [captura](baseline/inicio-1440.png) | [captura](baseline/inicio-390.png) | [captura](baseline/despues-archivo/inicio-1440.png) | [captura](baseline/despues-archivo/inicio-390.png) |
| `/nosotros` | [captura](baseline/nosotros-1440.png) | [captura](baseline/nosotros-390.png) | [captura](baseline/despues-archivo/nosotros-1440.png) | [captura](baseline/despues-archivo/nosotros-390.png) |
| `/servicios` | [captura](baseline/servicios-1440.png) | [captura](baseline/servicios-390.png) | [captura](baseline/despues-archivo/servicios-1440.png) | [captura](baseline/despues-archivo/servicios-390.png) |
| `/metodologia` | [captura](baseline/metodologia-1440.png) | [captura](baseline/metodologia-390.png) | [captura](baseline/despues-archivo/metodologia-1440.png) | [captura](baseline/despues-archivo/metodologia-390.png) |
| `/diferencia` | [captura](baseline/diferencia-1440.png) | [captura](baseline/diferencia-390.png) | [captura](baseline/despues-archivo/diferencia-1440.png) | [captura](baseline/despues-archivo/diferencia-390.png) |
| `/contacto` | [captura](baseline/contacto-1440.png) | [captura](baseline/contacto-390.png) | [captura](baseline/despues-archivo/contacto-1440.png) | [captura](baseline/despues-archivo/contacto-390.png) |
| `/serviciodi` | [captura](baseline/serviciodi-1440.png) | [captura](baseline/serviciodi-390.png) | [captura](baseline/despues-archivo/serviciodi-1440.png) | [captura](baseline/despues-archivo/serviciodi-390.png) |

Las capturas varían en elementos animados (texto del hero, revelados al desplazarse y saludo retardado del chatbot); no son comparaciones píxel a píxel deterministas. No se encontraron errores nuevos atribuibles al archivo de assets.

## Validación de consola y red

- Las siete páginas cargaron antes y después.
- `/diferencia` mostró los mismos dos 404 preexistentes en ambas resoluciones: `/img/pacasmayo.webp` y `/img/bcp.webp`.
- Las otras seis rutas no presentaron 404, errores de página ni solicitudes fallidas. No se detectaron nuevos errores de consola/red.
- No se enviaron los formularios POST `/contacto` ni `/chatbot`.

## Pendiente por riesgo o falta de cambio seguro

| ID | Estado |
|---|---|
| H02 | No se quitaron reglas CSS activas: los **≈42.6 KiB** son una estimación estática global, no ahorro seguro. No se demostró que quitar una regla repetida preserve la cascada y sus contextos `@media`. |
| H03 | Sin cambios. Se preservaron todas las reglas `.ibg-header`, el header píldora y los `!important`. |
| H04 | Sin cambios. Se preservaron el SVG, las tarjetas pastel y los estilos de “Nuestra esencia”. |
| H05 | Sin cambios de variables ni colores para evitar alterar la apariencia. |
| H06 / H10 | No se movieron ni editaron vendor, `.min.css`, Bootstrap ni Font Awesome. |
| H07 | Se archivó `prueba.blade.php`; el layout `layouts/app.blade.php` queda pendiente por posibles consumidores externos. |
| H08 | No se extrajeron scripts inline: no se confirmó ningún bloque idéntico y extraer código solo parecido podría cambiar IDs, estado u orden. |
| H09 | Solo reporte; no se modificó backend. La protección anti-spam/rate limit de `/contacto` y `/chatbot` sigue pendiente. |

También se dejaron intactos `public/css/_notes/style.css.mno` (metadatos que podrían necesitarse), `favicon.ico` vacío y las dependencias vendor/min. Se conservaron todos los cambios intencionales indicados por el usuario.
