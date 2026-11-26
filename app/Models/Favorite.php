<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Favorite
{
    public static function idsForUser(int $userId): array
    {
        $rows = Database::fetchAll('SELECT property_id FROM favorites WHERE user_id = ?', [$userId]);
        return array_map('intval', array_column($rows, 'property_id'));
    }

    public static function toggle(int $userId, int $propertyId): bool
    {
        $exists = Database::fetchOne(
            'SELECT id FROM favorites WHERE user_id = ? AND property_id = ?',
            [$userId, $propertyId]
        );
        if ($exists) {
            Database::query('DELETE FROM favorites WHERE id = ?', [(int) $exists['id']]);
            return false;
        }
        Database::query(
            'INSERT INTO favorites (user_id, property_id, created_at) VALUES (?, ?, ?)',
            [$userId, $propertyId, date('Y-m-d H:i:s')]
        );
        return true;
    }

    public static function listForUser(int $userId): array
    {
        return Database::fetchAll(
            'SELECT p.* FROM favorites f
             INNER JOIN properties p ON f.property_id = p.id
             WHERE f.user_id = ?
             ORDER BY f.created_at DESC',
            [$userId]
        );
    }
}
