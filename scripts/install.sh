#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."

sudo -A mysql <<'SQL'
CREATE USER IF NOT EXISTS 'sms_app'@'127.0.0.1' IDENTIFIED BY 'sms_app_password';
GRANT ALL PRIVILEGES ON sms.* TO 'sms_app'@'127.0.0.1';
FLUSH PRIVILEGES;
SQL

sudo -A mysql < database/init.sql
printf '%s\n' 'Database initialized. Login: admin@sms.local / Admin@123'
