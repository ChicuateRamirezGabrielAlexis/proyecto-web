<?php
function getDbConnection(): PDO {
    $host = getenv('DB_HOST') ?: 'mysql';
    $db   = getenv('DB_NAME') ?: 'ironforge_db';
    $user = getenv('DB_USER') ?: 'ironforge_user';
    $pass = getenv('DB_PASS') ?: 'IronForgePass2026';

    $dsn = "mysql:host={$host};dbname={$db};charset=utf8mb4";
    return new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE                  => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE       => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES         => false,
        PDO::MYSQL_ATTR_INIT_COMMAND       => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
    ]);
}
