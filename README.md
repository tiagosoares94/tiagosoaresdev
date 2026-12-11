# tiagosoares.dev

[![PHPCS](https://github.com/tiagosoares94/tiagosoaresdev/actions/workflows/phpcs.yml/badge.svg)](https://github.com/tiagosoares94/tiagosoaresdev/actions/workflows/phpcs.yml)
[![License: GPL v2](https://img.shields.io/badge/License-GPL_v2-blue.svg)](LICENSE)
[![Live site](https://img.shields.io/badge/live-tiagosoares.dev-00E5A0)](https://tiagosoares.dev)

My personal site: a single-page résumé built with WordPress, hosted on AWS EC2 behind Cloudflare.

[![Screenshot of tiagosoares.dev](docs/screenshot.jpg)](https://tiagosoares.dev)

## Stack

| Layer | Choice | Why |
|---|---|---|
| Edge | Cloudflare (DNS, proxy, SSL Full strict, edge cache, HTTP/3, Brotli) | Hides the origin IP, encrypts both hops, serves cached HTML from the edge |
| Server | AWS EC2 (t3.micro), Ubuntu 24.04 LTS | Free tier; LTS for security updates |
| Web server | Nginx 1.24 | Serves static files, hands PHP to PHP-FPM over FastCGI |
| App | PHP-FPM 8.3 + OPcache, WordPress | OPcache keeps compiled bytecode in memory |
| Database | MySQL 8.0 | Dedicated user with privileges on one database only |
| Theme | Custom block theme (`theme.json` + patterns) | No page builder, no plugins; content is code |

**Two languages, cache-friendly:** English at `/`, Portuguese at `/pt/` (a page rendered by
`templates/page-pt.html`), each with `hreflang` alternates. Browser-language detection runs in a tiny
inline script, so Cloudflare can cache the same HTML for everyone. A visitor's explicit choice
(language or dark/light theme) is saved in `localStorage` and applied before first paint.

**Content as code:** every section of the page is a block pattern in
`wp-content/themes/tiagosoares/patterns/`. The site is fully versioned in Git, and a deploy
is just `git pull`, with no database migration.

## Repository layout

```
docker-compose.yml          Local env mirroring production (Nginx + PHP-FPM + MySQL)
nginx/local.conf            Local Nginx server block
bin/setup-local.sh          One-time local install via WP-CLI
deploy/nginx/               Production Nginx server block
deploy/cloudflare-realip.sh Real visitor IP behind Cloudflare
wp-content/themes/tiagosoares/
  theme.json                Design tokens and global styles
  templates/index.html      Single-page template
  parts/                    Header and footer
  patterns/                 Hero, About, Experience, Stack, Contact
```

WordPress core, plugins, uploads and `wp-config.php` are not versioned: core is a dependency, and secrets never go into Git.

## Local development

Requires Docker with Compose.

```bash
./bin/setup-local.sh     # http://localhost:8080
docker compose run --rm wpcli wp <command>
docker compose down      # add -v to wipe the database
```

The theme folder is bind-mounted, so edits show up on reload.

## Production deploy

### 1. EC2
- Ubuntu Server 24.04 LTS, t3.micro, SSH key pair only.
- Security Group: 22 from my IP only; 80/443 open (ideally Cloudflare IP ranges only).
- Elastic IP attached; AWS Budget alert configured.

### 2. Hardening
```bash
sudo apt update && sudo apt upgrade -y
sudo fallocate -l 1G /swapfile && sudo chmod 600 /swapfile && sudo mkswap /swapfile && sudo swapon /swapfile
echo '/swapfile none swap sw 0 0' | sudo tee -a /etc/fstab
sudo ufw allow OpenSSH && sudo ufw allow 'Nginx Full' && sudo ufw enable
```
Swap keeps MySQL from being killed by the OOM killer on 1 GB of RAM. Security Group + UFW = defense in depth.

### 3. LEMP
```bash
sudo apt install -y nginx mysql-server php-fpm php-mysql php-xml php-curl php-gd php-mbstring php-zip php-intl php-imagick
sudo mysql_secure_installation
sudo mysql -e "CREATE DATABASE wordpress DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
  CREATE USER 'wp'@'localhost' IDENTIFIED BY '<strong-password>';
  GRANT ALL PRIVILEGES ON wordpress.* TO 'wp'@'localhost'; FLUSH PRIVILEGES;"
curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
chmod +x wp-cli.phar && sudo mv wp-cli.phar /usr/local/bin/wp
```

### 4. WordPress + theme
```bash
sudo mkdir -p /var/www/tiagosoares.dev && sudo chown -R www-data:www-data /var/www/tiagosoares.dev
cd /var/www/tiagosoares.dev
sudo -u www-data wp core download
sudo -u www-data wp config create --dbname=wordpress --dbuser=wp --dbpass='<strong-password>'
sudo -u www-data wp core install --url=https://tiagosoares.dev --title="Tiago Soares" \
  --admin_user=<user> --admin_password='<password>' --admin_email=<email> --skip-email

# Theme from Git, symlinked so a deploy is just `git pull`.
# The server clones it with a read-only deploy key (no write access from production).
ssh-keygen -t ed25519 -f ~/.ssh/tiagosoaresdev_deploy -N "" -C "deploy@tiagosoares.dev"
cat ~/.ssh/tiagosoaresdev_deploy.pub   # GitHub → repo Settings → Deploy keys → Add (read-only)
printf 'Host github.com\n  IdentityFile ~/.ssh/tiagosoaresdev_deploy\n  IdentitiesOnly yes\n' >> ~/.ssh/config
sudo mkdir -p /var/www/tiagosoaresdev && sudo chown "$USER" /var/www/tiagosoaresdev
git clone git@github.com:tiagosoares94/tiagosoaresdev.git /var/www/tiagosoaresdev
sudo ln -s /var/www/tiagosoaresdev/wp-content/themes/tiagosoares wp-content/themes/tiagosoares
sudo -u www-data wp theme activate tiagosoares
sudo -u www-data wp rewrite structure '/%postname%/'
sudo -u www-data wp plugin delete akismet hello
sudo -u www-data wp post create --post_type=page --post_name=pt --post_title="Português" --post_status=publish
```

Permissions: owner `www-data`, directories 755, files 644.

### 5. Nginx + Cloudflare Origin Certificate
1. Cloudflare → SSL/TLS → Origin Server → Create Certificate (covers `tiagosoares.dev` and `*.tiagosoares.dev`).
2. Save it as `/etc/ssl/cloudflare/tiagosoares.dev.pem` and `.key` (`chmod 600` on the key).
3. Enable the site:
```bash
sudo cp deploy/nginx/tiagosoares.dev.conf /etc/nginx/sites-available/tiagosoares.dev
sudo ln -s /etc/nginx/sites-available/tiagosoares.dev /etc/nginx/sites-enabled/
sudo rm /etc/nginx/sites-enabled/default
sudo ./deploy/cloudflare-realip.sh      # also runs nginx -t and reloads
```

### 6. Cloudflare
- DNS: `A tiagosoares.dev → Elastic IP` and `CNAME www → tiagosoares.dev`, both proxied (orange cloud).
- SSL/TLS: **Full (strict)**, Always Use HTTPS, minimum TLS 1.2, TLS 1.3 on. HSTS only after everything works.
- Cache Rule: cache everything (Edge TTL e.g. 2h), **except** when URI path starts with `/wp-admin`,
  equals `/wp-login.php`, or the cookie contains `wordpress_logged_in`.
- Speed: Brotli, HTTP/3, Early Hints.

Why Full (strict) and not Flexible: Flexible leaves Cloudflare → origin unencrypted and causes redirect loops with WordPress.

### 7. Validate
```bash
curl -sI https://tiagosoares.dev | grep -i cf-cache-status   # HIT from the second request
```
Then PageSpeed Insights / Lighthouse and axe for accessibility.

## Code quality

Every push runs [PHP_CodeSniffer](https://github.com/PHPCSStandards/PHP_CodeSniffer) with the [WordPress Coding Standards](https://github.com/WordPress/WordPress-Coding-Standards) (`WordPress-Extra`) on GitHub Actions. The ruleset lives in `phpcs.xml.dist`.

## Updating the site

```bash
ssh ubuntu@<server> 'cd /var/www/tiagosoaresdev && git pull'   # uses the deploy key
```
Then purge the Cloudflare cache (or wait for the edge TTL).

## License

[GPL-2.0](LICENSE), like WordPress itself.
