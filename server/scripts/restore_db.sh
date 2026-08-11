#!/usr/bin/env bash
set -euo pipefail
test "$#" -eq 1 && test -f "$1" || { echo "Usage: restore_db.sh backup.sql.gz";exit 2; }
read -rp "Type RESTORE: " answer; test "$answer" = RESTORE
gzip -dc -- "$1" | mysql callsync
