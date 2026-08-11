#!/usr/bin/env bash
set -euo pipefail
install -d -m 0700 /var/backups/callsync
mysqldump --single-transaction callsync | gzip > "/var/backups/callsync/callsync-$(date +%Y%m%d-%H%M%S).sql.gz"
find /var/backups/callsync -type f -name '*.sql.gz' -mtime +14 -delete
