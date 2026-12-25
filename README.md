# Genesis Ortiz, psicóloga

Página para pedir hora en la agenda de Medilink, con contacto por WhatsApp y correo, hecha en Laravel 13 con Blade, CSS y JavaScript.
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
| `config/agenda.php` | Enlace a la agenda de Medilink, WhatsApp y correo |
| `resources/views/inicio.blade.php` | La página, que junta las partes de `partials/` |
| `resources/views/partials/` | Encabezado, reserva, contacto y pie |
| `public/css/estilos.css` | Colores (primer bloque), tipografía y diseño |
| `public/js/letra.js` | Botón para agrandar la letra |
| `public/imagenes`, `public/logo`, `public/fuentes` | Ilustración, logo en SVG y PNG, y tipografías |

## Cómo funciona la reserva

El botón "Ver horas disponibles" abre la agenda de Genesis en Medilink. Los horarios, las reservas y los datos de los
pacientes se manejan allá: esta página no guarda nada.

## Pruebas

```bash
php artisan test
```

Las tipografías Alegreya y Atkinson Hyperlegible Next tienen licencia SIL Open Font License.
