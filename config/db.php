<?php

$mysqlUrl = getenv('MYSQL_URL') ?: null;
$databaseUrl = getenv('DATABASE_URL') ?: null;

if ($mysqlUrl !== null) {
    $parts = parse_url($mysqlUrl);

    return [
        'class' => \yii\db\Connection::class,
        'dsn' => sprintf(
            'mysql:host=%s;port=%s;dbname=%s',
            $parts['host'] ?? getenv('MYSQLHOST') ?: 'localhost',
            $parts['port'] ?? getenv('MYSQLPORT') ?: 3306,
            isset($parts['path']) ? ltrim($parts['path'], '/') : getenv('MYSQLDATABASE')
        ),
        'username' => $parts['user'] ?? getenv('MYSQLUSER') ?: 'root',
        'password' => $parts['pass'] ?? getenv('MYSQLPASSWORD') ?: '',
        'charset' => 'utf8mb4',
        'enableSchemaCache' => !YII_DEBUG,
        'schemaCacheDuration' => 3600,
        'schemaCache' => 'cache',
    ];
}

if ($databaseUrl !== null && str_starts_with($databaseUrl, 'postgres')) {
    $parts = parse_url($databaseUrl);

    return [
        'class' => \yii\db\Connection::class,
        'dsn' => sprintf(
            'pgsql:host=%s;port=%s;dbname=%s',
            $parts['host'] ?? 'localhost',
            $parts['port'] ?? 5432,
            isset($parts['path']) ? ltrim($parts['path'], '/') : ''
        ),
        'username' => $parts['user'] ?? '',
        'password' => $parts['pass'] ?? '',
        'charset' => 'utf8',
        'enableSchemaCache' => !YII_DEBUG,
        'schemaCacheDuration' => 3600,
        'schemaCache' => 'cache',
    ];
}

return [
    'class' => \yii\db\Connection::class,
    'dsn' => 'sqlite:' . dirname(__DIR__) . '/runtime/yiinventory.sqlite',
    'charset' => 'utf8',
];
