<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

final class Database
{
    private static ?PDO $instance = null;

    public static function connect(string $rootDir): PDO
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        $env = self::loadEnv($rootDir . '/.env');
        $host = $env['DB_HOST'] ?? getenv('DB_HOST') ?: '127.0.0.1';
        $port = $env['DB_PORT'] ?? getenv('DB_PORT') ?: '3306';
        $name = $env['DB_NAME'] ?? getenv('DB_NAME') ?: 'sanalcarsi';
        $user = $env['DB_USER'] ?? getenv('DB_USER') ?: 'root';
        $pass = $env['DB_PASS'] ?? getenv('DB_PASS') ?: '';
        $charset = $env['DB_CHARSET'] ?? getenv('DB_CHARSET') ?: 'utf8mb4';

        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset={$charset}";
        self::$instance = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        return self::$instance;
    }

    public static function reset(): void
    {
        self::$instance = null;
    }

    /** @return array<string, string> */
    private static function loadEnv(string $path): array
    {
        if (!is_file($path)) {
            return [];
        }
        $vars = [];
        foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                continue;
            }
            [$key, $val] = explode('=', $line, 2);
            $vars[trim($key)] = trim($val, " \t\n\r\0\x0B\"'");
        }

        return $vars;
    }
}
