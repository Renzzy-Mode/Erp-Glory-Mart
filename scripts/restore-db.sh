#!/usr/bin/env bash
set -euo pipefail

if [ $# -lt 1 ]; then
  echo "Usage: $0 <path-to-sql-file>"
  exit 1
fi

docker compose exec -T mariadb mariadb -ularavel -psecret erp_glory_mart < "$1"
echo "Restore selesai dari $1"
