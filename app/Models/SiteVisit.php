<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class SiteVisit
{
    public static function all(array $filters = []): array
    {
        $sql = 'SELECT v.*, p.title AS property_title, p.code AS property_code, p.slug AS property_slug,
                       p.location_district, p.location_city, p.main_image AS property_image
                FROM site_visits v
                INNER JOIN properties p ON v.property_id = p.id
                WHERE 1=1';
        $params = [];

        if (!empty($filters['user_id'])) {
            $sql .= ' AND v.user_id = ?';
            $params[] = (int) $filters['user_id'];
        }
        if (!empty($filters['status'])) {
            $sql .= ' AND v.status = ?';
            $params[] = $filters['status'];
        }

        $sql .= ' ORDER BY v.visit_date ASC, v.created_at DESC';
        if (!empty($filters['limit'])) {
            $sql .= ' LIMIT ' . (int) $filters['limit'];
        }
        return Database::fetchAll($sql, $params);
    }

    public static function create(array $data): int
    {
        Database::query(
            'INSERT INTO site_visits (property_id, user_id, visitor_name, visitor_email, visitor_phone, visit_date, visit_time, notes, status, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                (int) $data['property_id'],
                !empty($data['user_id']) ? (int) $data['user_id'] : null,
                trim($data['visitor_name']),
                trim($data['visitor_email']),
                trim($data['visitor_phone']),
                $data['visit_date'],
                $data['visit_time'],
                trim($data['notes'] ?? ''),
                'pending',
                date('Y-m-d H:i:s'),
            ]
        );
        return (int) Database::lastInsertId();
    }

    public static function updateStatus(int $id, string $status): void
    {
        Database::query('UPDATE site_visits SET status = ? WHERE id = ?', [$status, $id]);
    }

    public static function pendingCount(): int
    {
        return (int) Database::fetchColumn("SELECT COUNT(*) FROM site_visits WHERE status IN ('pending', 'confirmed')");
    }
}
