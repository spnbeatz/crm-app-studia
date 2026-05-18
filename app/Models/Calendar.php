<?php

require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../Core/Middleware.php';

// klasa do obsługi zapytań do bazy danych związanych z kalendarzem
class Calendar
{

    // metoda szukająca wizyty na podstawie przekazanego id
    public static function find(int $id): ?array
    {
        // połączenie z bazą
        $db = Database::connect();

        // zapytanie SQL
        $sql = "
            SELECT *
            FROM visits
            WHERE id = ?
        ";

        // przygotowanie zapytania
        $stmt = $db->prepare($sql);
        // przypisanie zmiennych
        $stmt->bind_param("i", $id);
        // wykonanie
        $stmt->execute();
        // pobranie zwróconych danych i zwrócenie ich
        $result = $stmt->get_result();
        $visit = $result->fetch_assoc();

        return $visit ?: null;
    }

    // metoda szukająca listy wizyt na podstawie klienta po przekazanej wartości client_id
    public static function findByClient(int $client_id): array
    {
        // połączenie z bazą
        $db = Database::connect();

        // zapytanie SQL
        $sql = "SELECT * FROM visits WHERE client_id = ?";
        // przygotowanie zapytania
        $stmt = $db->prepare($sql);
        // przypisanie zmiennej do zapytania
        $stmt->bind_param("i", $client_id);
        // wykonanie
        $stmt->execute();
        // pobranie danych i zwrócenie ich
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // metoda zwracająca listę wizyt jedynie z id, purpose i visit_date
    public static function small(int $userId): array
    {
        // połączenie z bazą
        $db = Database::connect();
        // przygotowanie zapytania SQL
        $stmt = $db->prepare("
            SELECT id, purpose, visit_date
            FROM visits
            WHERE created_by = ?
            ORDER BY visit_date
        ");
        $stmt->bind_param("i", $userId);
        // wykonanie i zwrócenie danych
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // metoda zwracająca listę wizyt zgodną z przekazaną datą
    public static function fetchDayVisits(string $date, int $userId): ?array
    {
        // $date w formacie "YYYY-MM-DD"

        // połączenie z bazą
        $db = Database::connect();

        // zapytanie SQL
        $sql = "
            SELECT 
                v.*,
                c.company_name
            FROM visits v
            JOIN clients c ON c.id = v.client_id
            WHERE DATE(v.visit_date) = ?
            AND v.created_by = ?
            ORDER BY v.visit_date ASC
        ";


        // przygotowanie zapytania
        $stmt = $db->prepare($sql);
        // przypisanie zmiennych
        $stmt->bind_param("si", $date, $userId);
        // wykonanie
        $stmt->execute();

        // pobranie wyników
        $result = $stmt->get_result();
        $visits = [];

        while ($row = $result->fetch_assoc()) {
            $visits[] = $row;
        }
        // zwrócenie danych
        return $visits ?: null;
    }

    // metoda pobierająca wizyty na podstawie zakresu dat
    public static function fetchMonthVisits(string $dateFrom, string $dateTo): ?array
    {
        // połączenie z bazą
        $db = Database::connect();
        // autoryzacja
        $user = Middleware::auth();
        $userId = $user->user_id ?? null;

        // zapytanie sql
        $sql = "
            SELECT id, visit_date, status
            FROM visits
            WHERE visit_date BETWEEN ? AND ?
            AND created_by = ?
            ORDER BY visit_date ASC
        ";

        // przygotowanie zapytania
        $stmt = $db->prepare($sql);
        // przypisanie zmiennych
        $stmt->bind_param("ssi", $dateFrom, $dateTo, $userId);
        // wykonanie
        $stmt->execute();
        // pobranie wyników i zwrócenie ich
        $result = $stmt->get_result();
        $visits = [];
        while ($row = $result->fetch_assoc()) {
            $visits[] = $row;
        }

        return $visits ?: null;
    }


    // metoda pobierająca wizyty, które są o statusie 'planowane'
    public static function upcoming(int $userId): array
    {
        // połączenie z bazą
        $db = Database::connect();

        // przygotowanie zapytania SQL
        $stmt = $db->prepare("
            SELECT 
                v.*, 
                c.company_name
            FROM visits v
            JOIN clients c ON c.id = v.client_id
            WHERE v.visit_date >= NOW()
            AND v.status = 'planowana'
            AND v.created_by = ?
            ORDER BY v.visit_date ASC
            LIMIT 5
        ");
        $stmt->bind_param('i', $userId);
        // wykonanie
        $stmt->execute();
        // pobranie i zwrócenie wyników
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // metoda aktualizująca status wizyty 
    public static function updateStatus(int $id, string $status): bool
    {
        // połączenie z bazą
        $db = Database::connect();
        // przygotowanie zapytania SQL
        $stmt = $db->prepare("UPDATE visits SET status = ? WHERE id = ?");
        // przypisanie zmiennych
        $stmt->bind_param("si", $status, $id);
        // wykonanie
        return $stmt->execute();
    }

    // metoda aktualizująca wybraną wizytę w bazie danych
    public static function update(int $id, array $data): bool
    {
        // połączenie z bazą
        $db = Database::connect();
        // przygotowanie zapytania SQL
        $stmt = $db->prepare("
            UPDATE visits
            SET client_id = ?, visit_date = ?, purpose = ?, notes = ?, status = ?, updated_at = NOW()
            WHERE id = ?
        ");

        // przypisanie zmiennych
        $stmt->bind_param(
            "issssi",
            $data['client_id'],
            $data['visit_date'],
            $data['purpose'],
            $data['notes'],
            $data['status'],
            $id
        );
        // wykonanie
        return $stmt->execute();
    }

    // metoda tworząca nową wizytę w bazie danych
    public static function create(array $data): bool
    {
        // połączenie z bazą
        $db = Database::connect();
        // przygotowanie zapytania
        $stmt = $db->prepare("
            INSERT INTO visits (client_id, visit_date, purpose, notes, status, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        // przypisanie zmiennych
        $stmt->bind_param(
            "issss",
            $data['client_id'],
            $data['visit_date'],
            $data['purpose'],
            $data['notes'],
            $data['status'],
        );
        // wykonanie
        return $stmt->execute();
    }

    // metoda usuwająca wybraną wizytę z bazy danych
    public static function delete(int $id): bool
    {
        // połączenie z bazą
        $db = Database::connect();
        // przygotowanie zapytania
        $stmt = $db->prepare("DELETE FROM visits WHERE id = ?");
        //przypisanie zmiennych
        $stmt->bind_param("i", $id);
        // wykonanie
        return $stmt->execute();
    }


}
