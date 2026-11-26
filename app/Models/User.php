<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Helpers;

class User
{
    public static function findByEmail(string $email): ?array
    {
        return Database::fetchOne('SELECT * FROM users WHERE LOWER(email) = LOWER(?)', [trim($email)]);
    }

    public static function find(int $id): ?array
    {
        return Database::fetchOne('SELECT id, name, email, phone, role, avatar_initials, title, created_at FROM users WHERE id = ?', [$id]);
    }

    public static function all(): array
    {
        return Database::fetchAll(
            'SELECT u.id, u.name, u.email, u.phone, u.role, u.avatar_initials, u.title, u.created_at,
                    (SELECT COUNT(*) FROM transactions t WHERE t.buyer_id = u.id) AS total_orders,
                    (SELECT COUNT(*) FROM properties p WHERE p.agent_id = u.id) AS total_listings
             FROM users u
             ORDER BY CASE u.role WHEN \'admin\' THEN 1 WHEN \'agent\' THEN 2 ELSE 3 END, u.created_at DESC'
        );
    }

    public static function agents(): array
    {
        return Database::fetchAll(
            "SELECT id, name, email, phone, role, avatar_initials, title FROM users WHERE role IN ('admin', 'agent') ORDER BY name ASC"
        );
    }

    public static function create(array $data): int
    {
        $name = trim($data['name']);
        $role = in_array($data['role'] ?? 'customer', ['admin', 'agent', 'customer'], true) ? $data['role'] : 'customer';
        $defaultTitle = match ($role) {
            'admin' => 'Administrator Sistem',
            'agent' => 'Property Consultant',
            default => 'Klien Terdaftar',
        };

        Database::query(
            'INSERT INTO users (name, email, phone, password_hash, role, avatar_initials, title, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $name,
                strtolower(trim($data['email'])),
                trim($data['phone'] ?? ''),
                password_hash($data['password'], PASSWORD_BCRYPT),
                $role,
                Helpers::initials($name),
                trim($data['title'] ?? '') ?: $defaultTitle,
                date('Y-m-d H:i:s'),
            ]
        );
        return (int) Database::lastInsertId();
    }

    public static function updateRole(int $id, string $role): void
    {
        if (!in_array($role, ['admin', 'agent', 'customer'], true)) {
            return;
        }
        Database::query('UPDATE users SET role = ? WHERE id = ?', [$role, $id]);
    }
}
