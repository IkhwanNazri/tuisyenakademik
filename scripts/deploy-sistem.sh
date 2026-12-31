#!/usr/bin/env bash
# deploy-sistem: tarik kod terbaru dari GitHub dan pasang di server (Hostinger).
#   deploy-sistem           deploy jika ada commit baru
#   deploy-sistem --force   deploy semula walaupun tiada commit baru
#
# Seluruh kerja dalam main() supaya bash baca skrip ini habis dulu sebelum
# git menukar fail ini sendiri. Tiada npm di server: public/build datang dari repo.

APP_DIR="$(cd "$(dirname "$(readlink -f "${BASH_SOURCE[0]}")")/.." && pwd)"
BRANCH="main"
BACKUP_DIR="${BACKUP_DIR:-$HOME/backups/adak}"
BACKUP_SIMPAN=10
DEPLOY_LOG="$APP_DIR/storage/logs/deploy.log"
PENANDA="$APP_DIR/storage/logs/deploy-berjaya"   # commit terakhir yang dipasang sampai habis
JANAAN=(public/js/filament public/css/filament public/js/guava)   # dijana semula oleh composer

hijau() { printf '\033[32m%s\033[0m\n' "$*"; }
kuning() { printf '\033[33m%s\033[0m\n' "$*"; }
merah() { printf '\033[31m%s\033[0m\n' "$*"; }
langkah() { printf '\n\033[1;36m==> %s\033[0m\n' "$*"; }

env_val() {
    { grep -E "^$1=" .env || true; } | tail -1 | cut -d= -f2- | tr -d '\r' | sed -E "s/^\"(.*)\"$/\1/; s/^'(.*)'$/\1/"
}

berubah() {
    # Benar jika mana-mana laluan yang diberi berubah antara commit lama dan baru.
    [ "$FORCE" = 1 ] && return 0
    ! git diff --quiet "$LAMA" "$BARU" -- "$@"
}

backup_db() {
    local db user pass host port fail
    db=$(env_val DB_DATABASE); user=$(env_val DB_USERNAME); pass=$(env_val DB_PASSWORD)
    host=$(env_val DB_HOST); port=$(env_val DB_PORT)
    mkdir -p "$BACKUP_DIR"; chmod 700 "$BACKUP_DIR"
    fail="$BACKUP_DIR/db-$(date +%Y%m%d-%H%M%S)-${LAMA:0:7}.sql"
    MYSQL_PWD="$pass" mysqldump --no-tablespaces --single-transaction \
        -h "${host:-127.0.0.1}" -P "${port:-3306}" -u "$user" "$db" > "$fail"
    tail -1 "$fail" | grep -q 'Dump completed' || { merah "Backup DB tak lengkap: $fail"; return 1; }
    hijau "Backup DB: $fail ($(du -h "$fail" | cut -f1))"
    ls -1t "$BACKUP_DIR"/db-*.sql | tail -n +$((BACKUP_SIMPAN + 1)) | xargs -r rm -f
}

habis() {
    local kod=$?
    [ "$TUTUP" = 1 ] && { php artisan up >/dev/null 2>&1 || true; }
    [ "$kod" = 0 ] || merah "Deploy GAGAL. Website kekal terbuka. Betulkan masalah di atas, kemudian jalankan deploy-sistem lagi."
}

main() {
    set -euo pipefail
    FORCE=0; TUTUP=0
    [ "${1:-}" = "--force" ] && FORCE=1
    cd "$APP_DIR"
    trap habis EXIT

    langkah "Semak GitHub"
    git fetch --quiet origin "$BRANCH"
    LAMA=$(cat "$PENANDA" 2>/dev/null || true)
    git merge-base --is-ancestor "${LAMA:-tiada}" HEAD 2>/dev/null || LAMA=$(git rev-parse HEAD)
    BARU=$(git rev-parse "origin/$BRANCH")

    if [ "$LAMA" = "$BARU" ] && [ "$FORCE" = 0 ]; then
        hijau "Server dah terkini ($(git log -1 --format='%h %s')). Tiada apa nak deploy."
        echo "Guna 'deploy-sistem --force' untuk deploy semula."
        exit 0
    fi

    git checkout --quiet -- "${JANAAN[@]}"
    if [ -n "$(git status --porcelain --untracked-files=no)" ]; then
        merah "Ada fail diubah terus di server. Deploy dibatalkan supaya perubahan tak hilang:"
        git status --short --untracked-files=no
        echo "Semak dengan: git diff"
        exit 1
    fi

    if [ "$LAMA" != "$BARU" ]; then
        echo "Commit baru yang akan dipasang:"
        git log --format='  %h  %s  (%an, %cd)' --date=format:'%d/%m %H:%M' "$LAMA..$BARU"
    fi
    if [ "$FORCE" = 0 ] && berubah resources/js resources/css && ! berubah public/build; then
        kuning "Amaran: design berubah tapi public/build tidak. Jalankan 'npm run build' di laptop, commit dan push."
    fi

    langkah "Backup database"
    backup_db

    # Tutup website hanya bila perlu, supaya callback bayaran ToyyibPay tidak terlepas
    if berubah composer.json composer.lock database/migrations; then
        langkah "Mod penyelenggaraan"
        TUTUP=1
        php artisan down --retry=15
    fi

    langkah "Tarik kod"
    git merge --ff-only "origin/$BRANCH"

    if berubah composer.json composer.lock; then
        langkah "composer install"
        "$(command -v composer2 || echo composer)" install --no-dev --optimize-autoloader --no-interaction
    else
        echo "composer: pakej sama, kemas kini senarai kelas sahaja."
        "$(command -v composer2 || echo composer)" dump-autoload --no-dev --optimize --no-scripts --no-interaction --quiet
    fi

    langkah "Migration"
    php artisan migrate --force

    langkah "Cache"
    php artisan optimize:clear >/dev/null

    if [ "$TUTUP" = 1 ]; then php artisan up; TUTUP=0; fi

    echo "$BARU" > "$PENANDA"
    echo "$(date '+%Y-%m-%d %H:%M:%S') | ${LAMA:0:7} -> ${BARU:0:7} | $(git log -1 --format='%s')" >> "$DEPLOY_LOG"

    langkah "Siap"
    hijau "Deploy berjaya: $(git log -1 --format='%h %s')"
    echo "Versi sebelum ni: ${LAMA:0:7}   Backup DB: $BACKUP_DIR"
}

main "$@"
exit
