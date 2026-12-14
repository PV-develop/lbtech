#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"

"$ROOT/bx" exec --user=bitrix php sh -c '
  cd /opt/www
  if [ ! -f bitrixsetup.php ]; then
    wget -O bitrixsetup.php https://www.1c-bitrix.ru/download/scripts/bitrixsetup.php
  fi
'

HOST="$(ipconfig getifaddr en0 2>/dev/null || true)"
HOST="${HOST:-127.0.0.1}"

printf 'Откройте мастер установки: http://%s:8588/bitrixsetup.php\n' "$HOST"
printf 'Выберите «1С-Битрикс: Управление сайтом», редакцию «Малый бизнес».\n'
printf 'База: сервер mysql, пользователь root, новая база sitemanager.\n'
printf 'Пароль root находится только в локальном integration/env-docker/.env_mysql.\n'
