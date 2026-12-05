#!/usr/bin/env bash
# One-time local setup: start containers, install WordPress, activate the theme.
set -euo pipefail
cd "$(dirname "$0")/.."

[ -f .env ] || { cp .env.example .env; echo "Created .env from .env.example"; }

docker compose up -d

echo "Waiting for WordPress files and database..."
until docker compose exec -T php test -f /var/www/html/wp-config.php; do sleep 2; done

# The db healthcheck in docker-compose.yml already guarantees MySQL is ready.
# (Avoid `wp db check`: the Alpine MariaDB client in the CLI image can't use MySQL 8's caching_sha2_password.)
wp() { docker compose run --rm -T wpcli wp "$@"; }

if ! wp core is-installed >/dev/null 2>&1; then
  wp core install \
    --url="http://localhost:8080" \
    --title="Tiago Soares" \
    --admin_user=admin \
    --admin_password=admin \
    --admin_email=admin@example.com \
    --skip-email
fi

wp theme activate tiagosoares
wp rewrite structure '/%postname%/'
wp option update blogdescription "Senior WordPress Developer"
wp plugin delete akismet hello >/dev/null 2>&1 || true

# Portuguese version lives at /pt/ (rendered by templates/page-pt.html).
wp post list --post_type=page --name=pt --field=ID | grep -q . \
  || wp post create --post_type=page --post_name=pt --post_title="Português" --post_status=publish

echo
echo "Ready: http://localhost:8080  (admin: http://localhost:8080/wp-admin  user/pass: admin/admin)"
