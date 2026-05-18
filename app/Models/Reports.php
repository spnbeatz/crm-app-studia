<?php

require_once __DIR__ . '/../Core/Database.php';

// klasa do obsługi zapytań związanych z raportami
class Reports {

    // pobiera raport na podstawie jego id
    public static function find(int $id): ?array {
        $db = Database::connect();

        $stmt = $db->prepare("
            SELECT *
            FROM visit_reports
            WHERE id = ?
            LIMIT 1
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $report = $result->fetch_assoc();

        return $report ?: null;
    }

    // pobiera listę wszystkich raportów
    public static function all(int $userId): ?array {
        $db = Database::connect();

        $stmt = $db->prepare("
            SELECT *
            FROM reports
            WHERE created_by = ?
            ORDER BY report_date DESC
        ");

        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);

    }

    // pobiera listę raportów oczekujących na akceptację
    public static function pending(int $userId): array {
        $db = Database::connect();
        $stmt = $db->prepare("
            SELECT id, visit_id, description, interest_level, report_date
            FROM visit_reports
            WHERE status = 'oczekuje na akceptację'
            AND created_by = ?
            ORDER BY report_date
        ");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // aktualizuje wybrany raport
    public static function update(int $id, array $data): bool {
        $db = Database::connect();

        $stmt = $db->prepare("
            UPDATE visit_reports
            SET visit_id = ?, report_date = ?, description = ?, actions = ?, interest_level = ?, status = ?, updated_at = NOW()
            WHERE id = ?
        ");

        $stmt->bind_param(
            'isssssi',
            $data['visit_id'],
            $data['report_date'],
            $data['description'],
            $data['actions'],
            $data['interest_level'],
            $data['status'],
            $id
        );

        return $stmt->execute();
    }

    // tworzy nowy raport w bazie danych
    public static function create(array $data): bool {
        $db = Database::connect();

        $stmt = $db->prepare("
            INSERT INTO visit_reports (visit_id, report_date, description, actions, interest_level, status)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            'isssss',
            $data['visit_id'],
            $data['report_date'],
            $data['description'],
            $data['actions'],
            $data['interest_level'],
            $data['status'],
        );

        return $stmt->execute();
    }

    // usuwa wybrany raport z bazy danych
    public static function delete(int $id): bool
    {
        $db = Database::connect();
        $stmt = $db->prepare("DELETE FROM visit_reports WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}