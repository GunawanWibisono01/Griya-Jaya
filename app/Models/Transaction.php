<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Transaction
{
    public static function all(array $filters = []): array
    {
        $sql = 'SELECT t.*, p.title AS property_title, p.code AS property_code, p.slug AS property_slug,
                       p.location_city, p.location_district, p.main_image AS property_image, p.category AS property_category
                FROM transactions t
                INNER JOIN properties p ON t.property_id = p.id
                WHERE 1=1';
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= ' AND t.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['payment_method'])) {
            $sql .= ' AND t.payment_method = ?';
            $params[] = $filters['payment_method'];
        }
        if (!empty($filters['buyer_id'])) {
            $sql .= ' AND t.buyer_id = ?';
            $params[] = (int) $filters['buyer_id'];
        }
        if (!empty($filters['from'])) {
            $sql .= ' AND t.transaction_date >= ?';
            $params[] = $filters['from'];
        }
        if (!empty($filters['to'])) {
            $sql .= ' AND t.transaction_date <= ?';
            $params[] = $filters['to'];
        }
        if (!empty($filters['q'])) {
            $kw = '%' . trim($filters['q']) . '%';
            $sql .= ' AND (t.invoice_code LIKE ? OR t.buyer_name LIKE ? OR p.title LIKE ?)';
            array_push($params, $kw, $kw, $kw);
        }

        $sql .= ' ORDER BY t.created_at DESC, t.id DESC';
        if (!empty($filters['limit'])) {
            $sql .= ' LIMIT ' . (int) $filters['limit'];
        }
        return Database::fetchAll($sql, $params);
    }

    public static function find(int $id): ?array
    {
        return Database::fetchOne(
            'SELECT t.*, p.title AS property_title, p.code AS property_code, p.slug AS property_slug,
                    p.location_city, p.location_district, p.address AS property_address,
                    p.land_area, p.building_area, p.certificate, p.main_image AS property_image,
                    u.name AS agent_name, u.phone AS agent_phone
             FROM transactions t
             INNER JOIN properties p ON t.property_id = p.id
             LEFT JOIN users u ON p.agent_id = u.id
             WHERE t.id = ?',
            [$id]
        );
    }

    public static function create(array $data): int
    {
        $now = date('Y-m-d H:i:s');
        $invoice = 'INV-GJ-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));

        Database::query(
            'INSERT INTO transactions (
                invoice_code, property_id, buyer_id, buyer_name, buyer_email, buyer_phone, buyer_nik,
                payment_method, property_price, booking_fee, down_payment, tenor_years, monthly_estimate,
                status, payment_proof, notes, transaction_date, created_at, updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $invoice,
                (int) $data['property_id'],
                !empty($data['buyer_id']) ? (int) $data['buyer_id'] : null,
                trim($data['buyer_name']),
                trim($data['buyer_email']),
                trim($data['buyer_phone']),
                trim($data['buyer_nik'] ?? ''),
                $data['payment_method'],
                (int) $data['property_price'],
                (int) ($data['booking_fee'] ?? 25000000),
                (int) ($data['down_payment'] ?? 0),
                (int) ($data['tenor_years'] ?? 15),
                (int) ($data['monthly_estimate'] ?? 0),
                $data['status'] ?? 'pending',
                $data['payment_proof'] ?? null,
                trim($data['notes'] ?? ''),
                $data['transaction_date'] ?? date('Y-m-d'),
                $now,
                $now,
            ]
        );

        $id = (int) Database::lastInsertId();
        self::syncPropertyStatus((int) $data['property_id'], $data['status'] ?? 'pending');
        return $id;
    }

    public static function updateStatus(int $id, string $status, ?string $notes = null): void
    {
        $trx = self::find($id);
        if (!$trx) {
            return;
        }
        $now = date('Y-m-d H:i:s');
        if ($notes !== null && trim($notes) !== '') {
            Database::query(
                'UPDATE transactions SET status = ?, notes = ?, updated_at = ? WHERE id = ?',
                [$status, trim($notes), $now, $id]
            );
        } else {
            Database::query(
                'UPDATE transactions SET status = ?, updated_at = ? WHERE id = ?',
                [$status, $now, $id]
            );
        }
        self::syncPropertyStatus((int) $trx['property_id'], $status);
    }

    public static function updateProof(int $id, string $proofUrl): void
    {
        Database::query(
            'UPDATE transactions SET payment_proof = ?, updated_at = ? WHERE id = ?',
            [$proofUrl, date('Y-m-d H:i:s'), $id]
        );
    }

    private static function syncPropertyStatus(int $propertyId, string $trxStatus): void
    {
        $newPropStatus = match ($trxStatus) {
            'completed' => 'sold',
            'dp_verified', 'kpr_process' => 'booked',
            'cancelled' => 'available',
            default => null,
        };
        if ($newPropStatus !== null) {
            Property::updateStatus($propertyId, $newPropStatus);
        }
    }

    public static function summary(): array
    {
        $row = Database::fetchOne(
            "SELECT
                COUNT(*) AS total_count,
                COALESCE(SUM(CASE WHEN status != 'cancelled' THEN property_price ELSE 0 END), 0) AS total_gmv,
                COALESCE(SUM(CASE WHEN status = 'completed' THEN property_price ELSE 0 END), 0) AS realized_sales,
                SUM(CASE WHEN status IN ('pending', 'dp_verified', 'kpr_process') THEN 1 ELSE 0 END) AS active_bookings,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed_count
             FROM transactions"
        );
        return $row ?: [
            'total_count' => 0,
            'total_gmv' => 0,
            'realized_sales' => 0,
            'active_bookings' => 0,
            'completed_count' => 0,
        ];
    }

    public static function monthlyAnalytics(): array
    {
        // Works identically across SQLite and MySQL using SUBSTR(transaction_date, 1, 7)
        return Database::fetchAll(
            "SELECT SUBSTR(transaction_date, 1, 7) AS ym,
                    COUNT(*) AS trx_count,
                    COALESCE(SUM(property_price), 0) AS total_value
             FROM transactions
             WHERE status != 'cancelled'
             GROUP BY SUBSTR(transaction_date, 1, 7)
             ORDER BY ym ASC"
        );
    }
}
