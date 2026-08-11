#!/usr/bin/env bash
set -euo pipefail
test "$EUID" -eq 0 || { echo "Run as root";exit 1; }
. /etc/os-release; test "$ID" = ubuntu || { echo "Ubuntu required";exit 1; }
apt-get update
DEBIAN_FRONTEND=noninteractive apt-get install -y nginx mariadb-server php-fpm php-mysql php-cli openssl
install -d -m 0750 /etc/callsync /var/www/callsync /var/backups/callsync
cp -a server/public server/src /var/www/callsync/
mysql -e "CREATE DATABASE IF NOT EXISTS callsync CHARACTER SET utf8mb4"
mysql callsync < server/schema.sql
echo "Complete config and install nginx config; see docs."
