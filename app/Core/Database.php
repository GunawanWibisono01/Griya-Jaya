<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $pdo = null;
    private static string $driver = 'sqlite';
    private static bool $bootstrapped = false;

    public static function pdo(): PDO
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $cfg = require BASE_PATH . '/config/database.php';
        self::$driver = $cfg['driver'];

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        if ($cfg['driver'] === 'mysql') {
            $charset = $cfg['charset'] ?? 'utf8mb4';
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                $cfg['host'],
                $cfg['port'],
                $cfg['database'],
                $charset
            );
            try {
                self::$pdo = new PDO($dsn, $cfg['username'], $cfg['password'], $options);
            } catch (PDOException $e) {
                $dbName = (string) $cfg['database'];
                // Auto-create database (e.g. griya_db) if MySQL reports Unknown database (1049)
                if ((int) ($e->errorInfo[1] ?? 0) === 1049 && preg_match('/^[a-zA-Z0-9_]+$/', $dbName)) {
                    $serverDsn = sprintf('mysql:host=%s;port=%d;charset=%s', $cfg['host'], $cfg['port'], $charset);
                    $tmpPdo = new PDO($serverDsn, $cfg['username'], $cfg['password'], $options);
                    $tmpPdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                    $tmpPdo = null;
                    self::$pdo = new PDO($dsn, $cfg['username'], $cfg['password'], $options);
                } else {
                    throw $e;
                }
            }
        } else {
            $dir = dirname($cfg['path']);
            if (!is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            self::$pdo = new PDO('sqlite:' . $cfg['path'], null, null, $options);
            self::$pdo->exec('PRAGMA foreign_keys = ON;');
            self::$pdo->exec('PRAGMA journal_mode = WAL;');
        }

        if (!self::$bootstrapped) {
            self::$bootstrapped = true;
            require_once BASE_PATH . '/database/bootstrap.php';
            bootstrapDatabase(self::$pdo, self::$driver);
        }

        return self::$pdo;
    }

    public static function driver(): string
    {
        if (self::$pdo === null) {
            self::pdo();
        }
        return self::$driver;
    }

    public static function query(string $sql, array $params = []): \PDOStatement
    {
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function fetchAll(string $sql, array $params = []): array
    {
        return self::query($sql, $params)->fetchAll();
    }

    public static function fetchOne(string $sql, array $params = []): ?array
    {
        $row = self::query($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    public static function fetchColumn(string $sql, array $params = []): mixed
    {
        return self::query($sql, $params)->fetchColumn();
    }

    public static function lastInsertId(): string
    {
        return self::pdo()->lastInsertId();
    }
}
