#!/bin/sh
set -eu

APP_ROOT=/var/www/html
PUBLIC_UPLOADS="${APP_ROOT}/public/uploads"
STORAGE_UPLOADS="${APP_ROOT}/storage/uploads"

is_mount() {
  awk -v path="$1" '$2 == path { found = 1 } END { exit found ? 0 : 1 }' /proc/mounts 2>/dev/null
}

# Uploaded images live in storage/uploads, reached through a public/uploads
# symlink, so one persistent volume on /var/www/html/storage keeps images,
# grant documents, and logs across redeployments. A volume mounted directly on
# public/uploads (the older setup) is left untouched.
mkdir -p "${STORAGE_UPLOADS}" "${APP_ROOT}/storage/logs" "${APP_ROOT}/storage/grant-documents"
if ! is_mount "${PUBLIC_UPLOADS}" && [ ! -L "${PUBLIC_UPLOADS}" ]; then
  if [ -d "${PUBLIC_UPLOADS}" ]; then
    cp -an "${PUBLIC_UPLOADS}/." "${STORAGE_UPLOADS}/" 2>/dev/null || true
    rm -rf "${PUBLIC_UPLOADS}"
  fi
  ln -s ../storage/uploads "${PUBLIC_UPLOADS}"
fi
chown -R www-data:www-data "${APP_ROOT}/storage"
if is_mount "${PUBLIC_UPLOADS}"; then
  chown -R www-data:www-data "${PUBLIC_UPLOADS}"
fi

if ! is_mount "${APP_ROOT}/storage" && ! is_mount "${PUBLIC_UPLOADS}"; then
  echo "WARNING: ${APP_ROOT}/storage is not on persistent storage. Uploaded images and grant documents will be lost on the next redeploy." >&2
  echo "WARNING: In Coolify, add a Persistent Storage volume with destination path ${APP_ROOT}/storage, then redeploy." >&2
fi

mysql_command() {
  MYSQL_PWD="${DB_PASSWORD:-}" mysql \
    --protocol=TCP \
    --host="${DB_HOST}" \
    --port="${DB_PORT:-3306}" \
    --user="${DB_USERNAME}" \
    --default-character-set=utf8mb4 \
    "${DB_DATABASE}" "$@"
}

run_sql_file() {
  source_file="$1"
  cleaned_file="/tmp/$(basename "${source_file}")"
  sed '/^[[:space:]]*USE[[:space:]]/Id' "${source_file}" > "${cleaned_file}"
  mysql_command < "${cleaned_file}"
  rm -f "${cleaned_file}"
}

table_exists() {
  table_name="$1"
  result="$(mysql_command --batch --skip-column-names --execute="SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = '${table_name}'")"
  [ "${result}" = "1" ]
}

if [ "${DB_BOOTSTRAP:-true}" = "true" ]; then
  : "${DB_HOST:?DB_HOST is required when DB_BOOTSTRAP=true}"
  : "${DB_DATABASE:?DB_DATABASE is required when DB_BOOTSTRAP=true}"
  : "${DB_USERNAME:?DB_USERNAME is required when DB_BOOTSTRAP=true}"

  elapsed=0
  timeout="${DB_WAIT_TIMEOUT:-60}"
  until mysql_command --execute="SELECT 1" >/dev/null 2>&1; do
    if [ "${elapsed}" -ge "${timeout}" ]; then
      echo "Database did not become ready within ${timeout} seconds." >&2
      exit 1
    fi
    elapsed=$((elapsed + 2))
    sleep 2
  done

  if ! table_exists "admins"; then
    echo "Initializing the EMB Chronicles database."
    schema_file="/tmp/emb-schema.sql"
    awk 'found { print } /^[[:space:]]*USE[[:space:]]+emb_chronicles;/ { found=1 }' /var/www/html/database/schema.sql > "${schema_file}"
    mysql_command < "${schema_file}"
    rm -f "${schema_file}"
    run_sql_file /var/www/html/database/seed.sql
  fi

  if ! table_exists "appointment_payments"; then
    echo "Applying email and appointment-payment migration."
    run_sql_file /var/www/html/database/migrations/20260731_email_payments.sql
  fi

  if ! table_exists "roles"; then
    echo "Applying role and access-control migration."
    run_sql_file /var/www/html/database/migrations/20260731_rbac.sql
  fi

  grant_form_count=0
  if table_exists "grant_forms"; then
    grant_form_count="$(mysql_command --batch --skip-column-names --execute="SELECT COUNT(*) FROM grant_forms WHERE slug = 'fiyff-fertility-support-grant'")"
  fi
  if [ "${grant_form_count}" = "0" ]; then
    echo "Applying managed grant-form migration."
    run_sql_file /var/www/html/database/migrations/20260731_grant_forms.sql
  fi

  editable_page_media_count="$(mysql_command --batch --skip-column-names --execute="SELECT COUNT(*) FROM page_content WHERE page_key = 'about' AND section_key = 'guide'")"
  if [ "${editable_page_media_count}" = "0" ]; then
    echo "Making static page images editable."
    run_sql_file /var/www/html/database/migrations/20260801_editable_page_media.sql
  fi

  availability_migration_count="$(mysql_command --batch --skip-column-names --execute="SELECT COUNT(*) FROM site_settings WHERE \`key\` = 'availability_maintenance_migration' AND \`value\` = '1'")"
  if [ "${availability_migration_count}" = "0" ]; then
    echo "Adding appointment availability and maintenance controls."
    run_sql_file /var/www/html/database/migrations/20260801_availability_maintenance.sql
  fi

  appointment_types_migration_count="$(mysql_command --batch --skip-column-names --execute="SELECT COUNT(*) FROM site_settings WHERE \`key\` = 'appointment_types_migration' AND \`value\` = '1'")"
  if [ "${appointment_types_migration_count}" = "0" ]; then
    echo "Adding database-backed appointment types and prices."
    run_sql_file /var/www/html/database/migrations/20260803_appointment_types.sql
  fi

  content_features_migration_count="$(mysql_command --batch --skip-column-names --execute="SELECT COUNT(*) FROM site_settings WHERE \`key\` = 'content_features_migration' AND \`value\` = '1'")"
  if [ "${content_features_migration_count}" = "0" ]; then
    echo "Adding blog publishing and public testimonial moderation."
    run_sql_file /var/www/html/database/migrations/20261019_content_features.sql
  fi

  security_hardening_migration_count="$(mysql_command --batch --skip-column-names --execute="SELECT COUNT(*) FROM site_settings WHERE \`key\` = 'security_hardening_migration' AND \`value\` = '1'")"
  if [ "${security_hardening_migration_count}" = "0" ]; then
    echo "Adding sign-in rate limits, grant-application protection, and branding access."
    run_sql_file /var/www/html/database/migrations/20261121_security_hardening.sql
  fi

  if ! table_exists "clinics"; then
    echo "Adding the clinic and hospital directory."
    run_sql_file /var/www/html/database/migrations/20261223_clinics.sql
  fi

  if [ "$(mysql_command --batch --skip-column-names --execute="SELECT COUNT(*) FROM site_settings WHERE \`key\` = 'living_thread_installed'")" = "0" ]; then
    run_sql_file /var/www/html/database/migrations/20261224_living_thread.sql
  fi

  if [ "$(mysql_command --batch --skip-column-names --execute="SELECT COUNT(*) FROM site_settings WHERE \`key\` = 'bundled_photos_installed'")" = "0" ]; then
    echo "Replacing starter stock photos with bundled photos."
    run_sql_file /var/www/html/database/migrations/20261229_bundled_photos.sql
  fi

fi

if [ -n "${DB_HOST:-}" ]; then
  php /var/www/html/docker/secure-admin.php || echo "Warning: could not check the administrator password." >&2
fi

exec "$@"
