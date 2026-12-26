# Genesis Ortiz, psicóloga

Página para pedir hora en la agenda de Medilink, con contacto por WhatsApp y correo, hecha en Laravel 13 con Blade, CSS y JavaScript.
Los mensajes del formulario y los correos que envía la página se guardan en MySQL, y Genesis los gestiona en una sección de la misma página que solo ella ve.

## Levantarla en el computador

Necesitas PHP 8.3 o superior y Composer. También MySQL 8. No hace falta Node.

```bash
composer run setup
php artisan migrate         # crea la base genesis_ortiz y sus tablas
php artisan panel:usuario   # crea la cuenta de Genesis, o le cambia la clave
php artisan serve
```

El usuario y la clave de MySQL van en `.env`. Si `migrate` no conecta, revisa `DB_USERNAME` y `DB_PASSWORD`.

La página queda en <http://localhost:8000> y Genesis entra en <http://localhost:8000/panel>.

## Dónde está cada cosa

| Archivo | Contenido |
| --- | --- |
| `config/agenda.php` | Enlace a la agenda de Medilink, WhatsApp y correo |
| `resources/views/inicio.blade.php` | La página, que junta las partes de `partials/` |
| `resources/views/partials/` | Encabezado, reserva, contacto y pie |
| `public/css/estilos.css` | Colores (primer bloque), tipografía y diseño |
| `resources/views/gestion/` | Sección de mensajes y correos que solo ve Genesis |
| `app/Services/Correos.php` | Envío y registro de correos |
| `public/js/` | Botón para agrandar la letra y conteo de toques |
| `public/imagenes`, `public/logo`, `public/fuentes` | Ilustración, logo en SVG y PNG, y tipografías |

## Cómo funciona la reserva

El botón "Ver horas disponibles" abre la agenda de Genesis en Medilink. Los horarios y las reservas se manejan allá.

## Qué guarda la base de datos

| Tabla | Contenido |
| --- | --- |
| `mensajes` | Nombre, correo, teléfono, mensaje, estado, nota interna y fecha en que aceptó la privacidad |
| `correos` | Cada correo que envía la página: destinatario, asunto, texto, estado y error si falló |
| `clics` | Toques en Medilink, WhatsApp y correo, sin guardar quién los hizo |
| `users` | La cuenta de Genesis, con la clave protegida |

El mensaje, la nota y el texto de los correos se guardan cifrados con `APP_KEY`. Si esa clave se pierde o cambia, no se
pueden volver a leer: guarda una copia en un lugar seguro y no corras `php artisan key:generate` sobre una base con datos.
`composer run setup` se puede repetir, porque conserva la clave que ya existe.

Lo que alguien escribe por WhatsApp o desde su propio correo no pasa por la página, así que no queda guardado aquí.

## Quién ve qué

Los pacientes nunca inician sesión: ven la página, reservan y dejan su mensaje. Genesis entra con su clave en `/panel` y
vuelve a la misma página, donde el servidor le agrega la sección "Tus mensajes". Sin su sesión, esa sección no se envía
al navegador, y la página no muestra ningún enlace para entrar.

## Enviar correos de verdad

Con `MAIL_MAILER=log` los correos no salen y quedan en `storage/logs/laravel.log`. Para enviarlos, en `.env` pon
`MAIL_MAILER=smtp` y los datos de la cuenta que envía. En Gmail, `MAIL_PASSWORD` es una contraseña de aplicación, no la
clave normal.

## Antes de publicarla

- El hosting necesita PHP 8.3, MySQL y HTTPS. Netlify no sirve para esta versión.
- En el `.env` del servidor: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` con https y `SESSION_SECURE_COOKIE=true`.
- Activa copias de seguridad de la base de datos y guarda `APP_KEY` aparte.
- Genesis debe revisar el texto de `resources/views/privacidad.blade.php`.
- Nunca subas `.env` ni datos de pacientes: el repositorio es público.

## Pruebas

```bash
php artisan test
```

Las tipografías Alegreya y Atkinson Hyperlegible Next tienen licencia SIL Open Font License.
