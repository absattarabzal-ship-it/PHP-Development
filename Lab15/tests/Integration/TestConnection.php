<?php
declare(strict_types=1);

namespace Tests\Integration;

use PDO;
use RuntimeException;

final class TestConnection
{
    private const ALLOWED_DBS = ['php_lab15_test'];

    public static function create(): PDO
    {
        if (($_ENV['APP_ENV'] ?? getenv('APP_ENV')) !== 'test') {
            throw new RuntimeException('Tests must run with APP_ENV=test');
        }

        $dsn  = (string)($_ENV['DB_DSN'] ?? getenv('DB_DSN'));
        $user = (string)($_ENV['DB_USER'] ?? getenv('DB_USER'));
        $pass = (string)($_ENV['DB_PASSWORD'] ?? getenv('DB_PASSWORD'));

        if (!preg_match('/dbname=([^;]+)/', $dsn, $m) || !in_array($m[1], self::ALLOWED_DBS, true)) {
            throw new RuntimeException('Database is not in test allow-list');
        }

        return new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
}