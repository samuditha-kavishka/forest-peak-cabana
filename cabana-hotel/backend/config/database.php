<?php

function backend_database(): PDO
{
    static $pdo;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = getenv('CABANA_DB_HOST') ?: '127.0.0.1';
    $port = getenv('CABANA_DB_PORT') ?: '3306';
    $name = getenv('CABANA_DB_NAME') ?: 'forest_peak_cabana';
    $user = getenv('CABANA_DB_USER') ?: 'root';
    $password = getenv('CABANA_DB_PASSWORD') ?: '';

    if (!preg_match('/^[A-Za-z0-9_]+$/', $name)) {
        throw new RuntimeException('Invalid database name configuration.');
    }

    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    return $pdo;
}
