#!/usr/bin/env bash
set -euo pipefail

PORT_TO_USE="${PORT:-80}"

php -r '
$host = getenv("MYSQLHOST") ?: getenv("DB_HOST");
$port = getenv("MYSQLPORT") ?: (getenv("DB_PORT") ?: "3306");
$database = getenv("MYSQLDATABASE") ?: getenv("DB_NAME");
$username = getenv("MYSQLUSER") ?: getenv("DB_USER");
$password = getenv("MYSQLPASSWORD");
if ($password === false) {
    $password = getenv("DB_PASSWORD");
}

if (!$host || !$database || !$username) {
    fwrite(STDERR, "Railway schema check skipped: database variables are not available.\n");
    exit(0);
}

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$database}",
        $username,
        $password === false ? "" : $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $column = $pdo->prepare("SHOW COLUMNS FROM baja_equipo LIKE \"estado_baja\"");
    $column->execute();
    if (!$column->fetchColumn()) {
        $pdo->exec("ALTER TABLE baja_equipo ADD COLUMN estado_baja VARCHAR(20) NOT NULL DEFAULT \"Activa\"");
        fwrite(STDOUT, "Railway schema repair: estado_baja added.\n");
    }
} catch (Throwable $e) {
    fwrite(STDERR, "Railway schema check failed: " . $e->getMessage() . "\n");
    exit(1);
}
'

sed -ri "s/^Listen [0-9]+/Listen ${PORT_TO_USE}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT_TO_USE}>/" /etc/apache2/sites-available/000-default.conf

mkdir -p \
  /var/www/html/htdocs/assets \
  /var/www/html/htdocs/admin/assets \
  /var/www/html/htdocs/uploads/equipos \
  /var/www/html/app/backend/runtime \
  /var/www/html/app/frontend/runtime \
  /var/www/html/app/console/runtime

chown -R www-data:www-data \
  /var/www/html/htdocs/assets \
  /var/www/html/htdocs/admin/assets \
  /var/www/html/htdocs/uploads \
  /var/www/html/app/backend/runtime \
  /var/www/html/app/frontend/runtime \
  /var/www/html/app/console/runtime

exec apache2-foreground
