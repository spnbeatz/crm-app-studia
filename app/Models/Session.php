<?php
require_once __DIR__ . '/../Core/Database.php';

// klasa zarządzająca zapytaniami do bazy danych związanych z sesjami użytkownika
class Session
{
    // tworzy nową sesję w bazie danych
    public static function create(
        int $userId, // id użytkownika
        string $token, // token
        int $ttlSeconds // czas trwania sesji
    ): void {
        $db = Database::connect();

        $stmt = $db->prepare(
            'INSERT INTO sessions 
            (user_id, token_hash, ip_address, user_agent, expires_at)
            VALUES (?, ?, ?, ?, ?)'
        );

        if (!$stmt) {
            throw new Exception($db->error);
        }

        $tokenHash = hash('sha256', $token); // token hashowany
        $ip = $_SERVER['REMOTE_ADDR'] ?? null; // adres ip logującego się uzytkownika
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? null; // nagłówek przeglądarki
        $expires = date('Y-m-d H:i:s', time() + $ttlSeconds); // data wygaśnięcia sesji

        $stmt->bind_param('issss', $userId, $tokenHash, $ip, $ua, $expires);
        $stmt->execute();
        $stmt->close();
    }

    // sprawdza czy istnieje sesja użytkownika w bazie danych
    public static function isValid(string $token): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT id FROM sessions
             WHERE token_hash = ?
               AND revoked_at IS NULL
               AND expires_at > NOW()
             LIMIT 1'
        );

        if (!$stmt) {
            throw new Exception($db->error);
        }

        $tokenHash = hash('sha256', $token);
        $stmt->bind_param('s', $tokenHash);
        $stmt->execute();

        $result = $stmt->get_result();
        // jeśli pobrano dane zwróć true
        $valid = $result && $result->num_rows > 0;

        $stmt->close();

        return $valid;
    }

    // unieważnia sesję w bazie danych
    public static function revoke(string $token): void
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'UPDATE sessions
             SET revoked_at = NOW()
             WHERE token_hash = ?'
        );

        if (!$stmt) {
            throw new Exception($db->error);
        }

        $tokenHash = hash('sha256', $token);
        $stmt->bind_param('s', $tokenHash);
        $stmt->execute();
        $stmt->close();
    }
}

