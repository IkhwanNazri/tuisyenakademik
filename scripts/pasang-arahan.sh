#!/usr/bin/env bash
# Sekali sahaja di server: daftar arahan deploy-sistem dan check-sistem.
set -euo pipefail
DIR="$(cd "$(dirname "$(readlink -f "${BASH_SOURCE[0]}")")" && pwd)"
RC="$HOME/.bashrc"
touch "$RC"
for a in deploy-sistem check-sistem; do
    sed -i "/^alias $a=/d" "$RC"
    echo "alias $a='bash \"$DIR/$a.sh\"'" >> "$RC"
done
# Login SSH baca .bash_profile dahulu; pastikan ia memuatkan .bashrc
PROFIL="$HOME/.bash_profile"
[ -f "$PROFIL" ] || { [ -f "$HOME/.profile" ] && PROFIL="$HOME/.profile"; }
grep -qs 'bashrc' "$PROFIL" || echo '[ -f ~/.bashrc ] && . ~/.bashrc' >> "$PROFIL"
echo "Siap. Jalankan: source ~/.bashrc"
