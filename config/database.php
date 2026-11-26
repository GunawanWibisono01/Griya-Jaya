<?php
declare(strict_types=1);

/**
 * Smart dual-engine database configuration resolver.
 * Priority:
 * 1. Railway / Cloud MYSQL_URL or DATABASE_URL (mysql://...)
 * 2. Railway individual MYSQLHOST / MYSQLDATABASE / MYSQLUSER / MYSQLPASSWORD
 * 3. Custom .env DB_CONNECTION=mysql + DB_HOST / DB_DATABASE / DB_USERNAME / DB_PASSWORD
 * 4. Automatic zero-config SQLite fallback at storage/database.sqlite
 */
if (!function_exists('resolveDatabaseConfig')) {
    function resolveDatabaseConfig(): array
    {
        $url = getenv('MYSQL_URL') ?: getenv('DATABASE_URL') ?: '';
        if ($url !== '' && (str_starts_with($url, 'mysql://') || str_starts_with($url, 'mariadb://'))) {
            $parts = parse_url($url);
            if ($parts !== false && !empty($parts['host'])) {
                return [
                    'driver' => 'mysql',
                    'host' => $parts['host'],
                    'port' => (int) ($parts['port'] ?? 3306),
                    'database' => ltrim((string) ($parts['path'] ?? ''), '/'),
                    'username' => isset($parts['user']) ? urldecode($parts['user']) : 'root',
                    'password' => isset($parts['pass']) ? urldecode($parts['pass']) : '',
                    'charset' => 'utf8mb4',
                ];
            }
        }

        $mysqlHost = getenv('MYSQLHOST') ?: '';
        $mysqlDb = getenv('MYSQLDATABASE') ?: '';
        if ($mysqlHost !== '' && $mysqlDb !== '') {
            return [
                'driver' => 'mysql',
                'host' => $mysqlHost,
                'port' => (int) (getenv('MYSQLPORT') ?: 3306),
                'database' => $mysqlDb,
                'username' => getenv('MYSQLUSER') ?: 'root',
                'password' => getenv('MYSQLPASSWORD') ?: '',
                'charset' => 'utf8mb4',
            ];
        }

        $dbConn = strtolower((string) (getenv('DB_CONNECTION') ?: ''));
        if ($dbConn === 'mysql') {
            return [
                'driver' => 'mysql',
                'host' => getenv('DB_HOST') ?: '127.0.0.1',
                'port' => (int) (getenv('DB_PORT') ?: 3306),
                'database' => getenv('DB_DATABASE') ?: 'griya_jaya',
                'username' => getenv('DB_USERNAME') ?: 'root',
                'password' => getenv('DB_PASSWORD') ?: '',
                'charset' => 'utf8mb4',
            ];
        }

        $sqlitePath = getenv('DB_SQLITE_PATH') ?: (STORAGE_PATH . '/database.sqlite');
        return [
            'driver' => 'sqlite',
            'path' => $sqlitePath,
        ];
    }
}

return resolveDatabaseConfig();
