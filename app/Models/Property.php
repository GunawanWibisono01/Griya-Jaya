<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Helpers;

class Property
{
    public static function all(array $filters = []): array
    {
        $sql = 'SELECT p.*, u.name AS agent_name, u.phone AS agent_phone, u.email AS agent_email, u.title AS agent_title, u.avatar_initials AS agent_initials
                FROM properties p
                LEFT JOIN users u ON p.agent_id = u.id
                WHERE 1=1';
        $params = [];

        if (!empty($filters['q'])) {
            $kw = '%' . trim($filters['q']) . '%';
            $sql .= ' AND (p.title LIKE ? OR p.location_city LIKE ? OR p.location_district LIKE ? OR p.address LIKE ? OR p.code LIKE ?)';
            array_push($params, $kw, $kw, $kw, $kw, $kw);
        }
        if (!empty($filters['city'])) {
            $sql .= ' AND p.location_city = ?';
            $params[] = $filters['city'];
        }
        if (!empty($filters['category'])) {
            $sql .= ' AND p.category = ?';
            $params[] = $filters['category'];
        }
        if (!empty($filters['status'])) {
            $sql .= ' AND p.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['bedrooms'])) {
            $sql .= ' AND p.bedrooms >= ?';
            $params[] = (int) $filters['bedrooms'];
        }
        if (!empty($filters['min_price'])) {
            $sql .= ' AND p.price >= ?';
            $params[] = (int) $filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $sql .= ' AND p.price <= ?';
            $params[] = (int) $filters['max_price'];
        }
        if (!empty($filters['featured'])) {
            $sql .= ' AND p.is_featured = 1';
        }

        $sort = $filters['sort'] ?? 'featured';
        $orderBy = match ($sort) {
            'price_asc' => 'p.price ASC',
            'price_desc' => 'p.price DESC',
            'newest' => 'p.created_at DESC, p.id DESC',
            'area_desc' => 'p.land_area DESC',
            default => 'p.is_featured DESC, CASE p.status WHEN \'available\' THEN 1 WHEN \'booked\' THEN 2 ELSE 3 END ASC, p.created_at DESC',
        };
        $sql .= ' ORDER BY ' . $orderBy;

        if (!empty($filters['limit'])) {
            $sql .= ' LIMIT ' . (int) $filters['limit'];
        }

        $rows = Database::fetchAll($sql, $params);
        return array_map([self::class, 'hydrate'], $rows);
    }

    public static function findBySlug(string $slug): ?array
    {
        $row = Database::fetchOne(
            'SELECT p.*, u.name AS agent_name, u.phone AS agent_phone, u.email AS agent_email, u.title AS agent_title, u.avatar_initials AS agent_initials
             FROM properties p
             LEFT JOIN users u ON p.agent_id = u.id
             WHERE p.slug = ?',
            [$slug]
        );
        return $row ? self::hydrate($row) : null;
    }

    public static function find(int $id): ?array
    {
        $row = Database::fetchOne(
            'SELECT p.*, u.name AS agent_name, u.phone AS agent_phone, u.email AS agent_email, u.title AS agent_title, u.avatar_initials AS agent_initials
             FROM properties p
             LEFT JOIN users u ON p.agent_id = u.id
             WHERE p.id = ?',
            [$id]
        );
        return $row ? self::hydrate($row) : null;
    }

    public static function incrementViews(int $id): void
    {
        Database::query('UPDATE properties SET views_count = views_count + 1 WHERE id = ?', [$id]);
    }

    public static function create(array $data): int
    {
        $now = date('Y-m-d H:i:s');
        $slug = self::uniqueSlug($data['title']);
        $code = !empty($data['code']) ? strtoupper(trim($data['code'])) : self::generateCode();

        Database::query(
            'INSERT INTO properties (
                code, slug, title, category, status, is_featured, price,
                location_city, location_district, address,
                land_area, building_area, bedrooms, bathrooms, carports, floors,
                certificate, electricity_watt, year_built, facing,
                description, features_json, main_image, gallery_json,
                agent_id, views_count, created_at, updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?, ?)',
            [
                $code,
                $slug,
                trim($data['title']),
                $data['category'],
                $data['status'] ?? 'available',
                !empty($data['is_featured']) ? 1 : 0,
                (int) $data['price'],
                trim($data['location_city']),
                trim($data['location_district']),
                trim($data['address']),
                (int) $data['land_area'],
                (int) $data['building_area'],
                (int) $data['bedrooms'],
                (int) $data['bathrooms'],
                (int) $data['carports'],
                (int) ($data['floors'] ?? 2),
                $data['certificate'] ?? 'SHM',
                (int) ($data['electricity_watt'] ?? 4400),
                (int) ($data['year_built'] ?? date('Y')),
                trim($data['facing'] ?? 'Utara'),
                trim($data['description']),
                json_encode($data['features'] ?? [], JSON_UNESCAPED_UNICODE),
                $data['main_image'],
                json_encode($data['gallery'] ?? [$data['main_image']], JSON_UNESCAPED_SLASHES),
                !empty($data['agent_id']) ? (int) $data['agent_id'] : null,
                $now,
                $now,
            ]
        );
        return (int) Database::lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $now = date('Y-m-d H:i:s');
        Database::query(
            'UPDATE properties SET
                title = ?, category = ?, status = ?, is_featured = ?, price = ?,
                location_city = ?, location_district = ?, address = ?,
                land_area = ?, building_area = ?, bedrooms = ?, bathrooms = ?, carports = ?, floors = ?,
                certificate = ?, electricity_watt = ?, year_built = ?, facing = ?,
                description = ?, features_json = ?, main_image = ?, gallery_json = ?,
                agent_id = ?, updated_at = ?
             WHERE id = ?',
            [
                trim($data['title']),
                $data['category'],
                $data['status'],
                !empty($data['is_featured']) ? 1 : 0,
                (int) $data['price'],
                trim($data['location_city']),
                trim($data['location_district']),
                trim($data['address']),
                (int) $data['land_area'],
                (int) $data['building_area'],
                (int) $data['bedrooms'],
                (int) $data['bathrooms'],
                (int) $data['carports'],
                (int) ($data['floors'] ?? 2),
                $data['certificate'] ?? 'SHM',
                (int) ($data['electricity_watt'] ?? 4400),
                (int) ($data['year_built'] ?? date('Y')),
                trim($data['facing'] ?? 'Utara'),
                trim($data['description']),
                json_encode($data['features'] ?? [], JSON_UNESCAPED_UNICODE),
                $data['main_image'],
                json_encode($data['gallery'] ?? [$data['main_image']], JSON_UNESCAPED_SLASHES),
                !empty($data['agent_id']) ? (int) $data['agent_id'] : null,
                $now,
                $id,
            ]
        );
    }

    public static function updateStatus(int $id, string $status): void
    {
        Database::query('UPDATE properties SET status = ?, updated_at = ? WHERE id = ?', [$status, date('Y-m-d H:i:s'), $id]);
    }

    public static function delete(int $id): void
    {
        Database::query('DELETE FROM properties WHERE id = ?', [$id]);
    }

    public static function stats(): array
    {
        $row = Database::fetchOne(
            "SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN status = 'available' THEN 1 ELSE 0 END) AS available,
                SUM(CASE WHEN status = 'booked' THEN 1 ELSE 0 END) AS booked,
                SUM(CASE WHEN status = 'sold' THEN 1 ELSE 0 END) AS sold,
                COALESCE(SUM(CASE WHEN status = 'available' THEN price ELSE 0 END), 0) AS inventory_value
             FROM properties"
        );
        return $row ?: ['total' => 0, 'available' => 0, 'booked' => 0, 'sold' => 0, 'inventory_value' => 0];
    }

    public static function categoryBreakdown(): array
    {
        return Database::fetchAll(
            'SELECT category, COUNT(*) AS total FROM properties GROUP BY category ORDER BY total DESC'
        );
    }

    public static function distinctCities(): array
    {
        $rows = Database::fetchAll('SELECT DISTINCT location_city FROM properties ORDER BY location_city ASC');
        return array_column($rows, 'location_city');
    }

    private static function generateCode(): string
    {
        $count = (int) Database::fetchColumn('SELECT COUNT(*) FROM properties') + 1;
        return sprintf('GJ-%s-%03d', date('Y'), $count + random_int(10, 99));
    }

    private static function uniqueSlug(string $title): string
    {
        $base = Helpers::slugify($title);
        $slug = $base;
        $i = 2;
        while (Database::fetchColumn('SELECT COUNT(*) FROM properties WHERE slug = ?', [$slug]) > 0) {
            $slug = $base . '-' . $i;
            $i++;
        }
        return $slug;
    }

    private static function hydrate(array $row): array
    {
        $row['features'] = json_decode((string) ($row['features_json'] ?? '[]'), true) ?: [];
        $row['gallery'] = json_decode((string) ($row['gallery_json'] ?? '[]'), true) ?: [$row['main_image']];
        if (empty($row['gallery'])) {
            $row['gallery'] = [$row['main_image']];
        }
        return $row;
    }
}
