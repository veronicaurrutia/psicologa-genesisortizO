# Publicar en la Raspberry

La página corre en Docker con su propia red, volumen, base de datos y puerto, todo con el nombre `genesis-ortiz`.
No cambia los otros sitios ni reinicia Docker.

| Pieza | Qué hace |
| --- | --- |
| `web` | Laravel con Apache, solo en `127.0.0.1:8095` |
| `db` | MySQL 8.4, sin puerto hacia afuera |
| `genesis-ortiz-actualizar.timer` | Cada 5 minutos busca una versión nueva |
| `genesis-ortiz-respaldar.timer` | Cada noche a las 03:30 guarda un respaldo |

## Cómo se actualiza sola

1. Al unir un cambio a `main`, GitHub corre las pruebas, construye la imagen para ARM y la publica en `ghcr.io`.
2. La Raspberry la descarga, respalda la base, aplica las migraciones y cambia la versión.
3. Si la nueva no responde, vuelve a la anterior. Las migraciones no se deshacen: para eso está el respaldo.

GitHub nunca entra a la Raspberry, así que no hay claves del servidor en GitHub. Tampoco hay un runner propio, porque en
un repositorio público podría ejecutar código de otra persona.

Los cambios en esta carpeta no llegan solos: en la Raspberry corre `git pull` y luego `deploy/genesis.sh instalar`.

## Instalar

Requisitos: sistema de 64 bits, Docker con `compose`, 700 MB de memoria libre y 4 GB de disco. El script los revisa y se
detiene si falta algo.

La primera vez, GitHub deja la imagen privada. En el perfil de GitHub, pestaña *Packages*, abre
`psicologa-genesisortizo`, entra a *Package settings* y en *Change visibility* elige *Public*. No se puede volver a privada;
contiene lo mismo que este repositorio, sin claves ni datos.

```bash
git clone https://github.com/veronicaurrutia/psicologa-genesisortizO.git /opt/genesis-ortiz
cd /opt/genesis-ortiz/deploy
./genesis.sh instalar
docker compose exec web php artisan panel:clave   # clave de Genesis para /panel
```

Si el puerto 8095 está ocupado: `PUERTO=8096 ./genesis.sh instalar`.

Para verla antes de publicarla, en tu computador corre `ssh -L 8095:127.0.0.1:8095 root@IP-DE-LA-RASPBERRY` y abre
<http://localhost:8095>.

## Dirección pública y correo

En `deploy/web.env` pon `APP_URL` con la dirección https y `MAIL_PASSWORD` con la contraseña de aplicación de Gmail.
Después corre `./genesis.sh aplicar`. Sin `MAIL_PASSWORD`, los mensajes se guardan igual y el panel muestra los correos como
fallidos.

El proxy o túnel debe apuntar a `http://127.0.0.1:8095`, conservar el nombre del sitio (`Host`) y mandar
`X-Forwarded-For` y `X-Forwarded-Proto`.

## Respaldos

Quedan 30 días en `deploy/respaldos`, en la misma tarjeta que la base. Copia a otro equipo, en un lugar privado, esa
carpeta **y** `deploy/web.env`: sin su `APP_KEY` los mensajes no se pueden leer.

Para restaurar uno, que reemplaza lo que haya en la base:

```bash
zcat respaldos/ARCHIVO.sql.gz | docker compose exec -T db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" mysql -u genesis genesis_ortiz'
```

## Otros comandos

```bash
./genesis.sh estado
./genesis.sh actualizar
./genesis.sh respaldar
docker compose logs --tail 50 web
```
