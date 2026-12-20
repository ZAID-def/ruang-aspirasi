#!/bin/sh
set -e

PORT="${PORT:-8080}"

# Bind Apache to Railway's dynamic PORT
sed -ri "s/^Listen [0-9]+/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Default Laravel settings when not explicitly set in Railway Variables
export APP_NAME="${APP_NAME:-Ruang Aspirasi}"
export APP_ENV="${APP_ENV:-production}"
export APP_DEBUG="${APP_DEBUG:-false}"
export APP_LOCALE="${APP_LOCALE:-id}"
export APP_TIMEZONE="${APP_TIMEZONE:-Asia/Jakarta}"
export LOG_CHANNEL="${LOG_CHANNEL:-stderr}"
export SESSION_DRIVER="${SESSION_DRIVER:-database}"
export CACHE_STORE="${CACHE_STORE:-database}"
export QUEUE_CONNECTION="${QUEUE_CONNECTION:-database}"

if [ -z "${APP_URL:-}" ] && [ -n "${RAILWAY_PUBLIC_DOMAIN:-}" ]; then
    export APP_URL="https://${RAILWAY_PUBLIC_DOMAIN}"
fi

# Map Railway MySQL plugin variables to Laravel DB_* variables if not already set
if [ -n "${MYSQL_URL:-}" ] || [ -n "${DB_URL:-}" ] || [ -n "${MYSQLHOST:-}" ] || [ -n "${DB_HOST:-}" ]; then
    export DB_CONNECTION="${DB_CONNECTION:-mysql}"
fi
if [ -n "${MYSQL_URL:-}" ] && [ -z "${DB_URL:-}" ]; then
    export DB_URL="${MYSQL_URL}"
fi
if [ -n "${MYSQLHOST:-}" ] && [ -z "${DB_HOST:-}" ]; then
    export DB_HOST="${MYSQLHOST}"
fi
if [ -n "${MYSQLPORT:-}" ] && [ -z "${DB_PORT:-}" ]; then
    export DB_PORT="${MYSQLPORT}"
fi
if [ -n "${MYSQLDATABASE:-}" ] && [ -z "${DB_DATABASE:-}" ]; then
    export DB_DATABASE="${MYSQLDATABASE}"
fi
if [ -n "${MYSQLUSER:-}" ] && [ -z "${DB_USERNAME:-}" ]; then
    export DB_USERNAME="${MYSQLUSER}"
fi
if [ -n "${MYSQLPASSWORD:-}" ] && [ -z "${DB_PASSWORD:-}" ]; then
    export DB_PASSWORD="${MYSQLPASSWORD}"
fi

# Warn and generate an ephemeral APP_KEY if the user has not set one yet
if [ -z "${APP_KEY:-}" ]; then
    export APP_KEY="$(php -r 'echo "base64:".base64_encode(random_bytes(32));')"
    echo "WARNING: APP_KEY is not set in Railway Variables. Generated a temporary key for this boot; set a permanent APP_KEY so sessions persist across redeploys."
fi

# Ensure writable directories exist
mkdir -p \
    storage/app/private \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

# Wait for database connectivity (useful on first deploy alongside MySQL service)
if [ "${DB_CONNECTION:-}" = "mysql" ] && { [ -n "${DB_HOST:-}" ] || [ -n "${DB_URL:-}" ]; }; then
    echo "Waiting for MySQL database..."
    tries=0
    until php -r '
        $url = getenv("DB_URL");
        if ($url) {
            $p = parse_url($url);
            $host = $p["host"] ?? "127.0.0.1";
            $port = $p["port"] ?? 3306;
            $db   = ltrim($p["path"] ?? "", "/");
            $user = urldecode($p["user"] ?? "root");
            $pass = urldecode($p["pass"] ?? "");
        } else {
            $host = getenv("DB_HOST") ?: "127.0.0.1";
            $port = getenv("DB_PORT") ?: 3306;
            $db   = getenv("DB_DATABASE") ?: "";
            $user = getenv("DB_USERNAME") ?: "root";
            $pass = getenv("DB_PASSWORD") ?: "";
        }
        new PDO("mysql:host={$host};port={$port};dbname={$db}", $user, $pass, array_filter([PDO::ATTR_TIMEOUT => 3, PDO::MYSQL_ATTR_SSL_CA => getenv("MYSQL_ATTR_SSL_CA")]));
    ' 2>/dev/null; do
        tries=$((tries + 1))
        if [ "$tries" -ge 30 ]; then
            echo "ERROR: Could not connect to MySQL after 30 attempts. Check DB_HOST/DB_PORT/DB_DATABASE/DB_USERNAME/DB_PASSWORD or MYSQL_URL."
            exit 1
        fi
        sleep 2
    done
    echo "MySQL is ready."

    # Cache config with resolved environment variables
    php artisan config:clear
    php artisan config:cache
    php artisan view:cache

    # Run database migrations
    echo "Running migrations..."
    php artisan migrate --force

    # Master data seeder is idempotent (updateOrCreate/firstOrCreate)
    echo "Seeding master data..."
    php artisan db:seed --class=MasterDataSeeder --force

    # Simulation data seeder is NOT idempotent — only run when pengguna table is empty
    SIMULASI="${ASPIRASI_DATA_SIMULASI:-true}"
    if [ "${SIMULASI}" = "true" ] || [ "${SIMULASI}" = "1" ]; then
        USER_COUNT="$(php -r '
            require "vendor/autoload.php";
            $app = require "bootstrap/app.php";
            $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
            echo Illuminate\Support\Facades\DB::table("pengguna")->count();
        ')"
        if [ "${USER_COUNT:-0}" = "0" ]; then
            echo "Seeding simulation data (first run)..."
            php artisan db:seed --class=DataSimulasiSeeder --force
        else
            echo "Skipping DataSimulasiSeeder (pengguna table already has ${USER_COUNT} rows)."
        fi
    fi
else
    echo "WARNING: No MySQL environment variables detected. Skipping migrations and seeding."
    php artisan config:clear
fi

# Ensure Apache user owns any files created during seeding/caching
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwx storage bootstrap/cache

echo "Starting Apache on port ${PORT}..."
exec apache2-foreground
