<?php

$dbHost = getenv('MYSQLHOST') ?: (getenv('DB_HOST') ?: 'SET_HOST');
$dbPort = getenv('MYSQLPORT') ?: (getenv('DB_PORT') ?: '3306');
$dbName = getenv('MYSQLDATABASE') ?: (getenv('DB_NAME') ?: 'SET_DATABASE');
$dbUser = getenv('MYSQLUSER') ?: (getenv('DB_USER') ?: 'SET_USERNAME');
$dbPass = getenv('MYSQLPASSWORD');
if ($dbPass === false) {
    $dbPass = getenv('DB_PASSWORD');
}
if ($dbPass === false) {
    $dbPass = 'SET_PASSWORD';
}

$databaseUrl = getenv('MYSQL_URL') ?: getenv('DATABASE_URL');
if (is_string($databaseUrl) && $databaseUrl !== '' && $dbHost === 'SET_HOST') {
    $parts = parse_url($databaseUrl);
    if (is_array($parts)) {
        $dbHost = $parts['host'] ?? $dbHost;
        $dbPort = isset($parts['port']) ? (string)$parts['port'] : $dbPort;
        $dbName = isset($parts['path']) ? ltrim($parts['path'], '/') : $dbName;
        $dbUser = isset($parts['user']) ? urldecode($parts['user']) : $dbUser;
        $dbPass = isset($parts['pass']) ? urldecode($parts['pass']) : $dbPass;
    }
}

return [
    'components' => [
        'db' => [
            'class' => \yii\db\Connection::class,
            'dsn' => "mysql:host={$dbHost};port={$dbPort};dbname={$dbName}",
            'username' => $dbUser,
            'password' => $dbPass,
            'charset' => 'utf8mb4',
        ],
        'mailer' => [
            'class' => \yii\symfonymailer\Mailer::class,
            'viewPath' => '@common/mail',
        ],
    ],
];
