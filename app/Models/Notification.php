<?php
require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Core/Flash.php';

// klasa obsługująca zapytania bazodanowe związane z powiadomieniami
class Notification
{
    // tworzy nowe powiadomienie w bazie danych
    public static function create(
        string $type, // typ powiadomienia (error, warning, info, success)
        string $message // treść powiadomienia
    ): void {
        // połączenie z bazą
        $db = Database::connect();
        // pobranie id zalogowanego użytkownika
        $userId = Auth::user()->user_id;
        // przygotowanie zapytania SQL
        $stmt = $db->prepare(
            "INSERT INTO notifications (user_id, type, message)
             VALUES (?, ?, ?)"
        );
        // przypisanie zmiennych 
        $stmt->bind_param('iss', $userId, $type, $message);
        // wykonanie zapytania
        $stmt->execute();
        // zamyka zapytanie
        $stmt->close();
        // dodaje nowe powiadomienie do sesji
        Flash::add($type, $message);
    }

    // pobiera powiadomienia które nie zostały przeczytane
    public static function unread(): array
    {
        // połączenie z bazą
        $db = Database::connect();
        // pobranie id użytkownika zalogowanego
        $userId = Auth::user()->user_id;
        // przygotowanie zapytania
        $stmt = $db->prepare(
            "SELECT * FROM notifications
             WHERE user_id = ? AND is_read = 0
             ORDER BY created_at DESC"
        );
        // przypisanie zmiennych
        $stmt->bind_param('i', $userId);
        // wykonanie zapytania
        $stmt->execute();
        // pobranie wyników
        $result = $stmt->get_result();

        $notifications = $result->fetch_all(MYSQLI_ASSOC);
        // zamknięcie zapytania
        $stmt->close();
        // zwrócenie wyników
        return $notifications;
    }

    // ustawia powiadomienie jako przeczytane
    public static function markAsRead(int $id): void
    {
        // połączenie z bazą
        $db = Database::connect();
        // przygotowanie zapytania
        $stmt = $db->prepare(
            "UPDATE notifications SET is_read = 1 WHERE id = ?"
        );
        // przypisanie zmiennej
        $stmt->bind_param('i', $id);
        // wykonanie i zamkniecie zapytania
        $stmt->execute();
        $stmt->close();
    }

    // pobranie listy wszystkich zapytań lub określonej liczby najnowszych
    public static function get(?int $limit = null): ?array
    {
        // pobranie id zalogowanego użytkownika
        $userId = Auth::user()->user_id;
        // połączenie z bazą
        $db = Database::connect();

        // zapytanie SQL
        $sql = 'SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC';

        // jeśli podano limit, dodajemy
        if ($limit !== null) {
            $sql .= ' LIMIT ?';
            $stmt = $db->prepare($sql);
            if (!$stmt) {
                throw new Exception($db->error);
            }
            $stmt->bind_param('ii', $userId, $limit);
        } else {
            $stmt = $db->prepare($sql);
            if (!$stmt) {
                throw new Exception($db->error);
            }
            $stmt->bind_param('i', $userId);
        }
        // wykonanie zapytania
        $stmt->execute();
        // pobranie danych, zamknięcie połączenia i zwrócenie danych
        $result = $stmt->get_result();
        $notifications = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $notifications ?: null;
    }

}
