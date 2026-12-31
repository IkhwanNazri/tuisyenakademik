#!/usr/bin/env bash
# check-sistem: tunjuk versi yang live, bila last update, dan sama ada WAJIB UPDATE dari GitHub.
# Kod keluar: 0 terkini, 10 wajib update, 1 ada masalah.

APP_DIR="$(cd "$(dirname "$(readlink -f "${BASH_SOURCE[0]}")")/.." && pwd)"
BRANCH="main"
DEPLOY_LOG="$APP_DIR/storage/logs/deploy.log"
PENANDA="$APP_DIR/storage/logs/deploy-berjaya"

hijau() { printf '\033[32m%s\033[0m\n' "$*"; }
kuning() { printf '\033[33m%s\033[0m\n' "$*"; }
merah() { printf '\033[31m%s\033[0m\n' "$*"; }
tajuk() { printf '\n\033[1;36m== %s ==\033[0m\n' "$*"; }

cd "$APP_DIR" || exit 1
status=0

tajuk "Versi yang live di server"
git log -1 --format='Commit  : %h%nMesej   : %s%nOleh    : %an%nDicommit: %cd' --date=format:'%d/%m/%Y %H:%M'

tajuk "Last update"
if [ -s "$DEPLOY_LOG" ]; then
    tail -5 "$DEPLOY_LOG" | tac | sed 's/^/  /'
else
    kuning "  Belum ada rekod (rekod bermula selepas deploy-sistem pertama)."
fi

tajuk "Banding dengan GitHub"
dari=$(cat "$PENANDA" 2>/dev/null)
git merge-base --is-ancestor "${dari:-tiada}" HEAD 2>/dev/null || dari=$(git rev-parse HEAD)
if git fetch --quiet origin "$BRANCH" 2>/dev/null; then
    belum=$(git rev-list --count "$dari..origin/$BRANCH")
    if [ "$belum" = 0 ]; then
        hijau "  Terkini. Server sama dengan GitHub."
    else
        status=10
        merah "  WAJIB UPDATE: $belum commit baru di GitHub belum dipasang."
        git log --format='    %h  %s  (%an, %cd)' --date=format:'%d/%m %H:%M' "$dari..origin/$BRANCH"
        kuning "  Jalankan: deploy-sistem"
    fi
else
    status=1
    merah "  Tak dapat hubungi GitHub, jadi tak pasti ada update atau tidak."
fi

ubah=$(git status --porcelain --untracked-files=no -- . ':!public/js/filament' ':!public/css/filament' ':!public/js/guava')
if [ -n "$ubah" ]; then
    kuning "  Fail diubah terus di server (akan halang deploy):"
    echo "$ubah" | sed 's/^/    /'
fi

tajuk "Database"
if senarai=$(php artisan migrate:status 2>/dev/null); then
    pending=$(echo "$senarai" | grep -c Pending)
    if [ "$pending" = 0 ]; then hijau "  Semua migration dah dijalankan."; else kuning "  $pending migration belum dijalankan."; fi
else
    status=1
    merah "  Tak dapat baca database."
fi

tajuk "Website"
url=$(grep -E '^APP_URL=' .env | tail -1 | cut -d= -f2- | tr -d "\"'\r")
case "$url" in ''|*localhost*|*127.0.0.1*) url="https://tuisyenakademikterbilang.com" ;; esac
kod=$(curl -sL -o /dev/null -w '%{http_code}' --max-time 10 "$url/login")
case "$kod" in
    200) hijau "  $url OK (HTTP 200)" ;;
    503) status=1; kuning "  Dalam mod penyelenggaraan (HTTP 503). Kalau deploy dah habis: php artisan up" ;;
    *)   status=1; merah "  Masalah: HTTP $kod. Semak: tail -30 $APP_DIR/storage/logs/laravel.log" ;;
esac
echo
exit $status
