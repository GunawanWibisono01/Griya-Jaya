<?php
declare(strict_types=1);

/**
 * Smart dual-engine database configuration resolver (default MySQL DB: griya_db).
 * Priority:
 * 1. Railway / Cloud MYSQL_URL, MYSQL_PUBLIC_URL, or DATABASE_URL (mysql://...)
 *    (If DB_DATABASE or MYSQLDATABASE is explicitly set, it overrides the URL database name)
 * 2. Railway individual MYSQLHOST / MYSQLPORT / MYSQLDATABASE / MYSQLUSER / MYSQLPASSWORD
 * 3. Custom .env DB_CONNECTION=mysql (or DB_HOST set) + DB_DATABASE (default: griya_db)
 * 4. Automatic zero-config SQLite fallback at storage/database.sqlite
 */
if (!function_exists('resolveDatabaseConfig')) {
    function resolveDatabaseConfig(): array
    {
        $explicitDb = trim((string) (getenv('DB_DATABASE') ?: ''));

        $url = getenv('MYSQL_URL') ?: getenv('MYSQL_PUBLIC_URL') ?: getenv('DATABASE_URL') ?: '';
        if ($url !== '' && (str_starts_with($url, 'mysql://') || str_starts_with($url, 'mariadb://'))) {
            $parts = parse_url($url);
            if ($parts !== false && !empty($parts['host'])) {
                $urlDb = ltrim((string) ($parts['path'] ?? ''), '/');
                return [
                    'driver' => 'mysql',
                    'host' => $parts['host'],
                    'port' => (int) ($parts['port'] ?? 3306),
                    'database' => $explicitDb !== '' ? $explicitDb : ($urlDb !== '' ? $urlDb : 'griya_db'),
                    'username' => isset($parts['user']) ? urldecode($parts['user']) : 'root',
                    'password' => isset($parts['pass']) ? urldecode($parts['pass']) : '',
                    'charset' => 'utf8mb4',
                ];
            }
        }

        $mysqlHost = trim((string) (getenv('MYSQLHOST') ?: ''));
        if ($mysqlHost !== '') {
            $mysqlDb = $explicitDb !== '' ? $explicitDb : (trim((string) (getenv('MYSQLDATABASE') ?: '')) ?: 'griya_db');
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

        $dbConn = strtolower(trim((string) (getenv('DB_CONNECTION') ?: '')));
        $dbHost = trim((string) (getenv('DB_HOST') ?: ''));
        if ($dbConn === 'mysql' || ($dbConn === '' && $dbHost !== '')) {
            return [
                'driver' => 'mysql',
                'host' => $dbHost !== '' ? $dbHost : '127.0.0.1',
                'port' => (int) (getenv('DB_PORT') ?: 3306),
                'database' => $explicitDb !== '' ? $explicitDb : 'griya_db',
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
