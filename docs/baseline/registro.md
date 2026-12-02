# Línea base visual

**Fecha:** 2026-11-16  
**Entorno:** `http://127.0.0.1:8000`  
**Captura:** página completa (`fullPage`), a 1440 × 900 y 390 × 844.

## Capturas

| Ruta | Escritorio | Móvil |
|---|---|---|
| `/` | `inicio-1440.png` | `inicio-390.png` |
| `/nosotros` | `nosotros-1440.png` | `nosotros-390.png` |
| `/servicios` | `servicios-1440.png` | `servicios-390.png` |
| `/metodologia` | `metodologia-1440.png` | `metodologia-390.png` |
| `/diferencia` | `diferencia-1440.png` | `diferencia-390.png` |
| `/contacto` | `contacto-1440.png` | `contacto-390.png` |
| `/serviciodi` | `serviciodi-1440.png` | `serviciodi-390.png` |

## Errores de consola y red

| Ruta | Resultado en ambas resoluciones |
|---|---|
| `/` | Sin errores de consola, errores de página, respuestas 404 ni solicitudes fallidas. |
| `/nosotros` | Sin errores de consola, errores de página, respuestas 404 ni solicitudes fallidas. |
| `/servicios` | Sin errores de consola, errores de página, respuestas 404 ni solicitudes fallidas. |
| `/metodologia` | Sin errores de consola, errores de página, respuestas 404 ni solicitudes fallidas. |
| `/diferencia` | Dos respuestas 404: `/img/pacasmayo.webp` y `/img/bcp.webp`. La consola muestra un error por cada recurso. Sin errores de página ni otras solicitudes fallidas. |
| `/contacto` | Sin errores de consola, errores de página, respuestas 404 ni solicitudes fallidas. |
| `/serviciodi` | Sin errores de consola, errores de página, respuestas 404 ni solicitudes fallidas. |

No se enviaron los formularios POST `/contacto` ni `/chatbot`: no son páginas GET y su envío ejecutaría acciones de aplicación ajenas a una captura visual.

## Capturas posteriores al grupo de archivo

Se repitieron las 14 capturas en `despues-archivo/` después de mover únicamente los assets sin referencias comprobadas y la vista de prueba sin ruta. No apareció ningún error de página ni solicitud fallida nueva. En `/diferencia` persisten los mismos 404 de `/img/pacasmayo.webp` y `/img/bcp.webp`, en ambas resoluciones.

Las imágenes no son idénticas píxel a píxel: el hero con texto animado, las transiciones de revelado y el saludo retardado del chatbot varían entre cargas. Una repetición de `/contacto` confirmó que `.contact-container-card` está visible; la captura final de 390 px se tomó con el saludo cerrado. No se modificaron hojas CSS ni scripts activos.

## Estado de ejecución

Se completaron las 14 capturas iniciales y otras 14 después del grupo de archivo. No se modificó el código activo de la aplicación. La carpeta de trabajo no tiene raíz Git (`git rev-parse --show-toplevel` respondió `fatal: not a git repository`); el usuario autorizó continuar sin commits y acepta que no habrá reversión Git.
