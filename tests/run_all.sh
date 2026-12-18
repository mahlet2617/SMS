#!/usr/bin/env bash
set -euo pipefail

if [[ -z "${DB_NAME:-}" ]]; then
  echo "Set DB_NAME to an isolated test database containing 'test' or 'isolated'."
  exit 2
fi
if [[ "$DB_NAME" == "sms" || "$DB_NAME" != *test* && "$DB_NAME" != *isolated* ]]; then
  echo "Refusing destructive/isolated test run: DB_NAME='$DB_NAME'."
  exit 2
fi

cd "$(dirname "$0")/.."
php tests/run.php
php tests/academic_foundation.php
php tests/assessment_publication.php
php tests/rbac_object_scope.php
php tests/grade_governance.php
