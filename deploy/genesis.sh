#!/usr/bin/env bash
# Instala y mantiene la página en la Raspberry. Solo toca lo que se llama genesis-ortiz.
#   genesis.sh instalar | actualizar | respaldar | aplicar | estado
set -euo pipefail
umask 077
cd "$(dirname "$(readlink -f "$0")")"

LOCAL=genesis-ortiz
IMAGEN=${IMAGEN:-ghcr.io/veronicaurrutia/psicologa-genesisortizo}
FUENTE=https://github.com/veronicaurrutia/psicologa-genesisortizO

fin() { echo "ERROR: $*" >&2; exit 1; }
leer() { sed -n "s/^$1=//p" .env; }
azar() { head -c 32 /dev/urandom | "$@"; }

revisar_equipo() {
    [ "$(id -u)" = 0 ] || fin "corre esto como root."
    docker compose version >/dev/null 2>&1 || fin "falta Docker con el complemento compose."
    local programa
    for programa in ss curl flock; do
        command -v "$programa" >/dev/null || fin "falta el programa $programa."
    done
}

crear_configuracion() {
    [ -f .env ] && [ -f web.env ] && return
    { [ -f .env ] || [ -f web.env ]; } && fin "existe solo uno de .env y web.env. Recupera el que falta antes de seguir."
    # Con datos guardados, una APP_KEY nueva los dejaría ilegibles.
    docker volume inspect "${LOCAL}_datos" >/dev/null 2>&1 &&
        fin "ya hay una base de datos de Genesis, pero faltan .env y web.env. Recupéralos: tienen la clave que descifra los mensajes."

    local puerto=${PUERTO:-8095} memoria disco
    ss -Hltn | awk '{print $4}' | grep -q ":$puerto\$" && fin "el puerto $puerto está ocupado. Prueba con otro: PUERTO=8096 $0 instalar"
    memoria=$(awk '/^MemAvailable/ {print int($2 / 1024)}' /proc/meminfo)
    [ "$memoria" -ge 500 ] || fin "quedan $memoria MB de memoria libre y hacen falta 500 para no afectar al otro sitio."
    disco=$(df -Pm "$(docker info -f '{{.DockerRootDir}}')" | awk 'NR==2 {print $4}')
    [ "$disco" -ge 4000 ] || fin "quedan $disco MB de disco y hacen falta 4000."

    sed -e "s|^APP_KEY=.*|APP_KEY=base64:$(azar base64 -w0)|" -e "s|^APP_URL=.*|APP_URL=http://localhost:$puerto|" web.env.example > web.env
    printf 'PUERTO=%s\nDB_PASSWORD=%s\n' "$puerto" "$(azar sha256sum | cut -c1-48)" > .env
    echo "Configuración creada en $PWD (.env y web.env)."
}

responde() {
    local _
    for _ in $(seq 1 45); do
        # Esta pantalla usa la base de datos, así que prueba las dos cosas a la vez.
        curl -fsS -o /dev/null --max-time 5 "http://127.0.0.1:$(leer PUERTO)/panel/entrar" 2>/dev/null && return
        sleep 2
    done
    return 1
}

respaldar() {
    local archivo
    mkdir -p respaldos
    archivo=respaldos/genesis-$(date +%Y%m%d-%H%M%S).sql.gz
    # shellcheck disable=SC2016
    if ! docker compose exec -T db sh -c 'MYSQL_PWD="$DB_PASSWORD" exec mariadb-dump --single-transaction -h 127.0.0.1 -u "$DB_USERNAME" "$DB_DATABASE"' </dev/null | gzip > "$archivo.parcial"; then
        rm -f "$archivo.parcial"
        fin "no se pudo respaldar la base de datos."
    fi
    mv "$archivo.parcial" "$archivo"
    find respaldos -name 'genesis-*.sql.gz' -mtime +30 -delete
    echo "Respaldo: $PWD/$archivo"
}

volver_atras() {
    echo "$2" > .rechazada
    [ -n "$1" ] || fin "la página no arrancó. Mira: docker compose -f $PWD/compose.yaml logs web"
    docker tag "$1" "$LOCAL:actual"
    docker compose up -d --no-deps web
    responde || fin "la versión nueva falló y la anterior tampoco responde."
    fin "la versión nueva falló. Sigue funcionando la anterior."
}

# Deja la página en genesis-ortiz:nueva y, al instalar, la base de datos en genesis-ortiz:db.
obtener() {
    if [ -z "${CONSTRUIR:-}" ] && docker pull -q "$IMAGEN:latest" >/dev/null; then
        docker tag "$IMAGEN:latest" "$LOCAL:nueva"
        [ "$1" = instalar ] || return 0
        docker pull -q "$IMAGEN:db" >/dev/null
        docker tag "$IMAGEN:db" "$LOCAL:db"
        return
    fi
    [ "$1" = instalar ] || { echo "No se pudo descargar una versión publicada. Todo sigue igual."; exit 0; }
    echo "Construyendo la página en este equipo. Puede tardar varios minutos."
    docker build --label "org.opencontainers.image.source=$FUENTE" --target db -t "$LOCAL:db" ..
    docker build --label "org.opencontainers.image.source=$FUENTE" --target web -t "$LOCAL:nueva" ..
}

desplegar() {
    local nueva vieja
    obtener "$1"
    nueva=$(docker image inspect -f '{{.Id}}' "$LOCAL:nueva")
    vieja=$(cat .desplegada 2>/dev/null || true)

    if [ "$nueva" = "$vieja" ]; then
        [ "$1" = actualizar ] || docker compose up -d --wait
        echo "Ya está la última versión."
        return
    fi
    if [ "$nueva" = "$(cat .rechazada 2>/dev/null || true)" ]; then
        echo "La última versión ya falló antes. Se espera una nueva."
        return
    fi

    docker compose up -d --wait db
    [ -z "$vieja" ] || respaldar
    [ -z "$vieja" ] || docker tag "$vieja" "$LOCAL:anterior"
    docker tag "$nueva" "$LOCAL:actual"
    docker compose run --rm --no-deps -T web php artisan migrate --force </dev/null || volver_atras "$vieja" "$nueva"
    docker compose up -d --no-deps web || volver_atras "$vieja" "$nueva"
    responde || volver_atras "$vieja" "$nueva"

    echo "$nueva" > .desplegada
    rm -f .rechazada
    # Borra solo versiones viejas de esta página, nunca imágenes de otros sitios.
    docker image prune -f --filter "label=org.opencontainers.image.source=$FUENTE" >/dev/null
    echo "Versión nueva funcionando."
}

programar() {
    local tarea cuando
    [ -z "${SIN_TIMERS:-}" ] || return 0
    for tarea in actualizar respaldar; do
        [ "$tarea" = actualizar ] && cuando='*:0/5' || cuando='*-*-* 03:30'
        cat > "/etc/systemd/system/$LOCAL-$tarea.service" <<UNIDAD
[Unit]
Description=Genesis Ortiz: $tarea
After=docker.service network-online.target
Wants=network-online.target

[Service]
Type=oneshot
ExecStart=/usr/bin/env bash $PWD/genesis.sh $tarea
UNIDAD
        cat > "/etc/systemd/system/$LOCAL-$tarea.timer" <<UNIDAD
[Unit]
Description=Genesis Ortiz: $tarea

[Timer]
OnCalendar=$cuando
Persistent=true

[Install]
WantedBy=timers.target
UNIDAD
        chmod 644 "/etc/systemd/system/$LOCAL-$tarea".{service,timer}
    done
    systemctl daemon-reload
    systemctl enable --now "$LOCAL-actualizar.timer" "$LOCAL-respaldar.timer"
}

revisar_equipo
exec 9> .candado
flock -w 600 9 || fin "hay otra tarea en curso."

case "${1:-}" in
    instalar)
        crear_configuracion
        rm -f .rechazada
        desplegar instalar
        programar
        echo "Listo en http://127.0.0.1:$(leer PUERTO), visible solo desde la Raspberry."
        ;;
    actualizar) desplegar actualizar ;;
    respaldar) respaldar ;;
    aplicar) # después de editar web.env
        docker compose up -d --no-deps --force-recreate web
        responde || fin "la página no responde con esa configuración."
        echo "Cambios aplicados."
        ;;
    estado)
        docker compose ps
        [ -n "${SIN_TIMERS:-}" ] || systemctl list-timers "$LOCAL-*" --no-pager
        ;;
    *) fin "uso: $0 instalar | actualizar | respaldar | aplicar | estado" ;;
esac
