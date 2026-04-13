<?php
require_once __DIR__ . '/../Core/Database.php';

// klasa do obsługi zapytań bazodanowych związanych z klientami
class Client
{
    // pobiera listę wszystkich klientów z bazy danych
    public static function all(int $userId): array
    {
        // połączenie z bazą
        $db = Database::connect();

        // przygotowanie zapytania z parametrem
        $stmt = $db->prepare("
        SELECT *
        FROM clients
        WHERE created_by = ?
        ORDER BY id
    ");

        // przypisanie wartości parametru
        $stmt->bind_param("i", $userId);

        // wykonanie zapytania
        $stmt->execute();

        // pobranie wyników
        $result = $stmt->get_result();

        // zwrócenie wyników jako tablica asocjacyjna
        return $result->fetch_all(MYSQLI_ASSOC);
    }


    // pobranie listy klientów z samym id i nazwą
    public static function small(int $userId): array
    {
        // połączenie z bazą
        $db = Database::connect();

        // przygotowanie zapytania z parametrem
        $stmt = $db->prepare("
        SELECT id, company_name
        FROM clients
        WHERE created_by = ?
        ORDER BY company_name
        ");

        // przypisanie wartości parametru
        $stmt->bind_param("i", $userId);

        // wykonanie zapytania
        $stmt->execute();

        // pobranie wyników
        $result = $stmt->get_result();

        // zwrócenie wyników jako tablica asocjacyjna
        return $result->fetch_all(MYSQLI_ASSOC);
    }


    // pobranie klienta na podstawie przekazanego id
    public static function find(int $id): ?array
    {
        // połączenie z bazą
        $db = Database::connect();
        // przygotowanie zapytania
        $stmt = $db->prepare(
            "SELECT * FROM clients WHERE id = ?"
        );
        // przypisanie zmiennych
        $stmt->bind_param("i", $id);
        // wykonanie zapytania
        $stmt->execute();
        // pobranie i zwrócenie wyników
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    // tworzy nowego klienta w bazie danych
    public static function create(array $data): int|false
    {
        // połączenie z bazą
        $db = Database::connect();

        // przygotowanie zapytania SQL
        $stmt = $db->prepare("
            INSERT INTO clients (
                company_name,
                nip,
                address,
                industry,
                cooperation_status,
                category,
                potential,
                cooperation_status_category,
                contact_person,
                phone,
                email
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        // przypisanie zmiennych
        $stmt->bind_param(
            "sssssssssss",
            $data['company_name'],
            $data['nip'],
            $data['address'],
            $data['industry'],
            $data['cooperation_status'],
            $data['category'],
            $data['potential'],
            $data['cooperation_status_category'],
            $data['contact_person'],
            $data['phone'],
            $data['email']
        );

        if (!$stmt->execute()) {
            return false;
        }
        // zwrócenie id nowego klienta
        return $db->insert_id;
    }

    // aktualizacja wybranego klienta w bazie danych
    public static function update(int $clientId, array $data): bool
    {
        // połączenie z bazą
        $db = Database::connect();
        // przygotowanie zapytania
        $stmt = $db->prepare("
            UPDATE clients SET
                company_name = ?,
                nip = ?,
                address = ?,
                industry = ?,
                cooperation_status = ?,
                category = ?,
                potential = ?,
                cooperation_status_category = ?,
                updated_at = NOW(),
                contact_person = ?,
                phone = ?,
                email = ?
            WHERE id = ?
        ");

        // przypisanie zmiennych
        $stmt->bind_param(
            "sssssssssssi",
            $data['company_name'],
            $data['nip'],
            $data['address'],
            $data['industry'],
            $data['cooperation_status'],
            $data['category'],
            $data['potential'],
            $data['cooperation_status_category'],
            $data['contact_person'],
            $data['phone'],
            $data['email'],
            $clientId
        );
        // wykonanie zapytania
        return $stmt->execute();
    }
    // usuwa wybranego klienta z bazy danych
    public static function delete(int $clientId): bool
    {
        // połączenie z bazą
        $db = Database::connect();
        // przygotowanie zapytania
        $stmt = $db->prepare("DELETE FROM clients WHERE id = ?");
        // przypisanie zmiennych
        $stmt->bind_param("i", $clientId);
        // wykonanie zapytania
        return $stmt->execute();

    }

}
