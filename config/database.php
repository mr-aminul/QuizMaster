<?php

declare(strict_types=1);

/**
 * Database connection.
 *
 * Local (university / XAMPP): MySQL via DB_* constants below.
 * Vercel demo: set DB_DRIVER=sqlite (uses bundled SQLite copied to /tmp).
 */

define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('DB_NAME') ?: 'quizmaster');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? (string) getenv('DB_PASS') : '');
define('DB_CHARSET', 'utf8mb4');

function db_driver(): string
{
    $driver = strtolower((string) (getenv('DB_DRIVER') ?: 'mysql'));
    return in_array($driver, ['mysql', 'sqlite', 'pgsql'], true) ? $driver : 'mysql';
}

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $driver = db_driver();

    try {
        if ($driver === 'sqlite') {
            $source = APP_ROOT . '/database/quizmaster.sqlite';
            if (!is_file($source)) {
                throw new PDOException('SQLite database file missing. Run: php scripts/build-sqlite.php');
            }

            $path = $source;
            if (getenv('VERCEL') || getenv('AWS_LAMBDA_FUNCTION_NAME')) {
                $path = '/tmp/quizmaster.sqlite';
                if (!is_file($path)) {
                    if (!@copy($source, $path)) {
                        throw new PDOException('Could not prepare SQLite database in /tmp.');
                    }
                }
            }

            $pdo = new PDO('sqlite:' . $path, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            $pdo->exec('PRAGMA foreign_keys = ON');
        } elseif ($driver === 'pgsql') {
            $url = getenv('DATABASE_URL');
            if ($url) {
                $pdo = new PDO($url, null, null, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } else {
                $dsn = sprintf(
                    'pgsql:host=%s;port=%s;dbname=%s',
                    DB_HOST,
                    getenv('DB_PORT') ?: '5432',
                    DB_NAME
                );
                $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            }
        } else {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        exit('Database connection failed. For local setup import database/schema.sql and database/seed.sql, then check config/database.php.');
    }

    return $pdo;
}
