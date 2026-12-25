#!/usr/bin/env bash
set -euo pipefail

mkdir -p storage/backups
FILE="storage/backups/glorymart_$(date +%Y%m%d_%H%M%S).sql"
docker compose exec -T mariadb mariadb-dump -ularavel -psecret erp_glory_mart > "$FILE"
echo "Backup tersimpan di $FILE"
