<?php

require_once __DIR__ . '/../Core/Repository.php';

class CalendarRepository extends Repository
{
    public static function find(int $id): ?array
    {
        return self::fetchOne(
            "SELECT * FROM visits WHERE id = ?",
            'i',
            $id
        );
    }

    public static function findByClient(int $clientId): array
    {
        return self::fetchAll(
            "SELECT * FROM visits WHERE client_id = ?",
            'i',
            $clientId
        );
    }

    public static function create(array $data): bool
    {
        return self::execute(
            "INSERT INTO visits (client_id, visit_date, purpose, notes, status, created_at)
             VALUES (?, ?, ?, ?, ?, NOW())",
            'issss',
            $data['client_id'],
            $data['visit_date'],
            $data['purpose'],
            $data['notes'],
            $data['status']
        );
    }

    public static function update(int $id, array $data): bool
    {
        return self::execute(
            "UPDATE visits
             SET client_id = ?, visit_date = ?, purpose = ?, notes = ?, status = ?, updated_at = NOW()
             WHERE id = ?",
            'isssssi',
            $data['client_id'],
            $data['visit_date'],
            $data['purpose'],
            $data['notes'],
            $data['status'],
            $id
        );
    }

    public static function delete(int $id): bool
    {
        return self::execute(
            "DELETE FROM visits WHERE id = ?",
            'i',
            $id
        );
    }
}