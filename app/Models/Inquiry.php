<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Inquiry
{
    public static function all(): array
    {
        return Database::fetchAll('SELECT * FROM inquiries ORDER BY created_at DESC');
    }

    public static function create(array $data): int
    {
        Database::query(
            'INSERT INTO inquiries (name, email, phone, subject, message, status, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            [
                trim($data['name']),
                trim($data['email']),
                trim($data['phone']),
                trim($data['subject']),
                trim($data['message']),
                'unread',
                date('Y-m-d H:i:s'),
            ]
        );
        return (int) Database::lastInsertId();
    }

    public static function markReplied(int $id): void
    {
        Database::query("UPDATE inquiries SET status = 'replied' WHERE id = ?", [$id]);
    }
}
