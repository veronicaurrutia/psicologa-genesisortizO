# Genesis Ortiz, psicóloga

Página para pedir hora por WhatsApp o correo, hecha en Laravel 13 con Blade, CSS y JavaScript.
Por ahora es solo visual: no usa base de datos ni guarda información.

## Levantarla en el computador

Necesitas PHP 8.3 o superior y Composer. No hace falta Node ni base de datos.

```bash
composer run setup
php artisan serve
```

y entra a <http://localhost:8000>.

## Dónde está cada cosa

| Archivo | Contenido |
| --- | --- |
| `config/agenda.php` | WhatsApp, correo, horario, modalidades, días cerrados y horas tomadas |
| `resources/views/inicio.blade.php` | La página, que junta las partes de `partials/` |
| `resources/views/partials/` | Encabezado, reserva, contacto y pie |
| `public/css/estilos.css` | Colores (primer bloque), tipografía y diseño |
| `public/js/agenda.js` | Pasos de la reserva y armado del mensaje |
| `public/imagenes`, `public/logo`, `public/fuentes` | Ilustración, logo en SVG y PNG, y tipografías |

## Pendiente antes de publicar

- [ ] Poner el horario real en `config/agenda.php` y cambiar `horarioConfirmado` a `true`. Eso quita el aviso de arriba.
- [ ] Confirmar las modalidades: videollamada, consulta o ambas.
- [ ] Agregar los feriados y vacaciones en `diasCerrados`.

## Cómo funciona la reserva

La página arma un mensaje con los datos y lo abre en WhatsApp o en el correo. La hora queda reservada cuando
Genesis responde. Como nada se guarda, dos personas pueden pedir la misma hora. Para bloquear una hora ya tomada,
agrégala a `horasTomadas`.

## Pruebas

```bash
php artisan test
```

Las tipografías Alegreya y Atkinson Hyperlegible Next tienen licencia SIL Open Font License.
