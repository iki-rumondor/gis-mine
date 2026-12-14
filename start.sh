#!/usr/bin/env bash
set -e

is_port_in_use() {
    local port=$1
    if command -v lsof >/dev/null 2>&1; then
        lsof -iTCP:"$port" -sTCP:LISTEN >/dev/null 2>&1
    elif command -v ss >/dev/null 2>&1; then
        ss -ltn "sport = :$port" | grep -q ":$port"
    elif command -v nc >/dev/null 2>&1; then
        nc -z 127.0.0.1 "$port" >/dev/null 2>&1
    else
        (echo >/dev/tcp/127.0.0.1/"$port") >/dev/null 2>&1
    fi
}

find_available_port() {
    local port=$1
    local max=$((port + 50))
    while [ "$port" -lt "$max" ]; do
        if ! is_port_in_use "$port"; then
            echo "$port"
            return 0
        fi
        port=$((port + 1))
    done
    echo "Tidak ditemukan port tersedia mulai dari $1" >&2
    return 1
}

APP_PORT=$(find_available_port 8000)
DB_PORT=$(find_available_port 3306)

if [ "$APP_PORT" != "8000" ]; then
    echo "[Info] Port 8000 sedang dipakai. Menggunakan port alternatif: $APP_PORT"
fi
if [ "$DB_PORT" != "3306" ]; then
    echo "[Info] Port 3306 sedang dipakai. Menggunakan port MySQL alternatif: $DB_PORT"
fi

export APP_PORT
export DB_PORT
export APP_URL="http://localhost:${APP_PORT}"

echo "Menjalankan GIS Mine di port ${APP_PORT} (Database di port ${DB_PORT})..."
docker compose up -d --build

echo ""
echo "GIS Mine berhasil dijalankan!"
echo "  Peta Publik : http://localhost:${APP_PORT}"
echo "  Panel Admin : http://localhost:${APP_PORT}/admin (admin@mail.com / password)"
