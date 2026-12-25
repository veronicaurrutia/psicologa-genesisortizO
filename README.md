# Genesis Ortiz, psicóloga

Página para pedir hora por WhatsApp o correo. HTML, CSS y JavaScript sin dependencias ni compilación.

## Verla en el computador

Abre `index.html` en el navegador, o levanta un servidor local:

```bash
python3 -m http.server 8000
```

y entra a <http://localhost:8000>.

## Qué se cambia en cada archivo

| Archivo | Contenido |
| --- | --- |
| `config.js` | WhatsApp, correo, horario, modalidades, días cerrados y horas tomadas |
| `estilos.css` | Colores (primer bloque), tipografía y diseño |
| `index.html` | Textos |
| `app.js` | Pasos de la reserva y armado del mensaje |
| `imagenes/`, `logo/`, `fuentes/` | Ilustración, logo en SVG y PNG, y tipografías |

## Pendiente antes de publicar

- [ ] Poner el horario real en `config.js` y cambiar `horarioConfirmado` a `true`. Eso quita el aviso de arriba.
- [ ] Confirmar las modalidades: videollamada, consulta o ambas.
- [ ] Agregar los feriados y vacaciones en `diasCerrados`.

## Cómo funciona la reserva

La página arma un mensaje con los datos y lo abre en WhatsApp o en el correo. La hora queda reservada cuando
Genesis responde. No hay base de datos: nada se guarda, y dos personas pueden pedir la misma hora. Para bloquear
una hora ya tomada, agrégala a `horasTomadas` en `config.js`.

Las tipografías Alegreya y Atkinson Hyperlegible Next tienen licencia SIL Open Font License.
