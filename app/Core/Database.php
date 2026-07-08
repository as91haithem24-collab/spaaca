<?php

namespace App\Core;

use PDO;
use PDOException;

/**
 * Single shared PDO connection. All Models go through here.
 * Every query MUST use prepared statements — never interpolate values.
 */
class Database
{
    private static ?PDO $instance = null;

    public static function connection(): PDO
    {
        if (self::$instance === null) {
            $cfg = require dirname(__DIR__, 2) . '/config/database.php';
            $dsn = "mysql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['name']};charset={$cfg['charset']}";

            try {
                self::$instance = new PDO($dsn, $cfg['user'], $cfg['pass'], [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                // Never leak DSN/credentials to the client.
                error_log('[DB CONNECTION ERROR] ' . $e->getMessage());
                throw new \RuntimeException('Database connection failed', 0, $e);
            }
        }

        return self::$instance;
    }
}
