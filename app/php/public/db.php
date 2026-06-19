<?php
// Author: HAMAILI Ahmed-IMAD
// Shared PostgreSQL connection helper for all PHP pages.

function db(): PDO
{
    $host = getenv('DB_HOST') ?: 'postgres';
    $port = getenv('DB_PORT') ?: '5432';
    $name = getenv('DB_NAME') ?: 'allocationdb';
    $user = getenv('DB_USER') ?: 'allocation_user';
    $pass = getenv('DB_PASSWORD') ?: 'allocation_pass';

    $dsn = "pgsql:host={$host};port={$port};dbname={$name}";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    return $pdo;
}

function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
