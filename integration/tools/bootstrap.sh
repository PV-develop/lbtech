#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
ENV_DIR="$ROOT/env-docker"
ENV_REPOSITORY="https://github.com/bitrix-tools/env-docker.git"
ENV_COMMIT="8a577493146fb08580344dc11fcc52e6960a159e"

if ! command -v git >/dev/null 2>&1; then
  echo "Для установки окружения нужен git." >&2
  exit 1
fi

if ! command -v openssl >/dev/null 2>&1; then
  echo "Для генерации локальных паролей нужен openssl." >&2
  exit 1
fi

if [[ ! -d "$ENV_DIR/.git" ]]; then
  if [[ -e "$ENV_DIR" ]]; then
    echo "$ENV_DIR существует, но не является клоном env-docker. Разберите каталог вручную." >&2
    exit 1
  fi
  git clone --no-checkout "$ENV_REPOSITORY" "$ENV_DIR"
  git -C "$ENV_DIR" fetch --depth 1 origin "$ENV_COMMIT"
  git -C "$ENV_DIR" checkout --detach "$ENV_COMMIT"
fi

CURRENT_COMMIT="$(git -C "$ENV_DIR" rev-parse HEAD)"
if [[ "$CURRENT_COMMIT" != "$ENV_COMMIT" ]]; then
  echo "env-docker содержит другую версию: $CURRENT_COMMIT. Автоматическая замена отменена." >&2
  exit 1
fi

replace_placeholder() {
  local file="$1"
  local placeholder="$2"
  local secret="$3"

  if grep -q "$placeholder" "$file"; then
    sed -i '' "s/$placeholder/$secret/g" "$file"
  fi
}

umask 077
replace_placeholder "$ENV_DIR/.env_mysql" "CHANGE_MYSQL_ROOT_PASSWORD_HERE" "$(openssl rand -hex 24)"
replace_placeholder "$ENV_DIR/.env_postgresql" "CHANGE_POSTGRESQL_POSTGRES_PASSWORD_HERE" "$(openssl rand -hex 24)"
replace_placeholder "$ENV_DIR/.env_push" "CHANGE_SECURITY_KEY_HERE" "$(openssl rand -hex 64)"
chmod 600 "$ENV_DIR"/.env_*

mkdir -p "$ROOT/src/local/components" \
  "$ROOT/src/local/modules" \
  "$ROOT/src/local/templates" \
  "$ROOT/src/local/php_interface"

if command -v docker >/dev/null 2>&1; then
  "$ROOT/bx" config --quiet
  echo "Конфигурация окружения проверена."
else
  echo "Файлы подготовлены. После установки Docker выполните: integration/bx config --quiet" >&2
fi
