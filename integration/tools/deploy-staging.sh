#!/usr/bin/env bash
set -euo pipefail

INTEGRATION_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
REPOSITORY_ROOT="$(cd "$INTEGRATION_ROOT/.." && pwd)"
SSH_TARGET="${LBTECH_STAGING_SSH:-lbtech-test}"
REMOTE_ROOT="${LBTECH_STAGING_ROOT:-/home/p/prostor001/lbtech-test/public_html}"
REMOTE_DEPLOY="${LBTECH_STAGING_DEPLOY:-/home/p/prostor001/lbtech-deploy}"
DRY_RUN=0

if [[ "${1:-}" == "--dry-run" ]]; then
  DRY_RUN=1
  shift
fi

if [[ $# -eq 0 ]]; then
  echo "Использование: $0 [--dry-run] integration/src/local/... integration/src/public/..." >&2
  exit 2
fi

remote_path_for() {
  local source="$1"
  case "$source" in
    integration/src/local/*)
      printf '%s/local/%s\n' "$REMOTE_ROOT" "${source#integration/src/local/}"
      ;;
    integration/src/public/*)
      printf '%s/%s\n' "$REMOTE_ROOT" "${source#integration/src/public/}"
      ;;
    integration/tools/staging.htaccess)
      printf '%s/.htaccess\n' "$REMOTE_ROOT"
      ;;
    *)
      return 1
      ;;
  esac
}

lint_source() {
  local source="$1"
  case "$source" in
    *.php)
      "$INTEGRATION_ROOT/bx" cp "$REPOSITORY_ROOT/$source" php:/opt/www/.lbtech-deploy-lint.php >/dev/null
      "$INTEGRATION_ROOT/bx" exec --user=bitrix php php -l /opt/www/.lbtech-deploy-lint.php
      "$INTEGRATION_ROOT/bx" exec --user=bitrix php rm -f /opt/www/.lbtech-deploy-lint.php
      ;;
    *.js)
      node --check "$REPOSITORY_ROOT/$source"
      ;;
  esac
}

for source in "$@"; do
  if [[ "$source" == /* || "$source" == *..* || ! -f "$REPOSITORY_ROOT/$source" ]]; then
    echo "Недопустимый или отсутствующий файл: $source" >&2
    exit 2
  fi
  if ! remote_path_for "$source" >/dev/null; then
    echo "Файл вне разрешённых каталогов: $source" >&2
    exit 2
  fi
  lint_source "$source"
done

stamp="$(date +%Y%m%d-%H%M%S)"
backup_root="$REMOTE_DEPLOY/backups/$stamp"

for source in "$@"; do
  remote_path="$(remote_path_for "$source")"
  remote_dir="$(dirname "$remote_path")"
  remote_relative="${remote_path#"$REMOTE_ROOT"/}"
  backup_path="$backup_root/$remote_relative"

  if [[ $DRY_RUN -eq 1 ]]; then
    rsync -azn -e "ssh -o BatchMode=yes" "$REPOSITORY_ROOT/$source" "$SSH_TARGET:$remote_path"
    continue
  fi

  ssh -o BatchMode=yes "$SSH_TARGET" "mkdir -p '$remote_dir' '$(dirname "$backup_path")'; if [ -e '$remote_path' ]; then cp -p '$remote_path' '$backup_path'; fi"
  rsync -az -e "ssh -o BatchMode=yes" "$REPOSITORY_ROOT/$source" "$SSH_TARGET:$remote_path"

  if [[ "$source" == *.php ]]; then
    if ! ssh -o BatchMode=yes "$SSH_TARGET" "php8.2 -l '$remote_path'"; then
      ssh -o BatchMode=yes "$SSH_TARGET" "if [ -e '$backup_path' ]; then cp -p '$backup_path' '$remote_path'; else rm -f '$remote_path'; fi"
      echo "PHP lint на сервере не прошёл, файл восстановлен: $source" >&2
      exit 1
    fi
  fi
  printf 'Deployed: %s\n' "$source"
done

if [[ $DRY_RUN -eq 1 ]]; then
  printf 'Dry run завершён, серверные файлы не изменены\n'
else
  ssh -o BatchMode=yes "$SSH_TARGET" "php8.2 -r '\$_SERVER[\"DOCUMENT_ROOT\"]=\"$REMOTE_ROOT\"; define(\"NOT_CHECK_PERMISSIONS\",true); define(\"NO_AGENT_CHECK\",true); require \$_SERVER[\"DOCUMENT_ROOT\"].\"/bitrix/modules/main/include/prolog_before.php\"; BXClearCache(true); echo \"Bitrix cache cleared\\n\";'"
  printf 'Резервные копии: %s\n' "$backup_root"
fi
