<?php

require_once __DIR__ . '/../Core/Database.php';

// klasa zarrządzająca zapytaniami do bazy danych odnośnie statystyk
class Statistics
{

    // zwraca listę najczęściej kupowanych produktów
    public static function most_purchased(int $userId): ?array
    {
        $db = Database::connect();

        $stmt = $db->prepare("
            SELECT *
            FROM most_purchased_products
            WHERE user_id = ?
            LIMIT 6;
        ");

        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // zwraca łączną wartość sprzedaży w aktualnym miesiącu
    public static function month_sale_summary(int $userId): int
    {

        $db = Database::connect();

        $stmt = $db->prepare("
            SELECT COALESCE(SUM(o.total_amount), 0) AS total_sales
            FROM orders o
            JOIN clients c ON o.client_id = c.id
            WHERE YEAR(o.order_date) = YEAR(CURDATE())
            AND MONTH(o.order_date) = MONTH(CURDATE())
            AND c.created_by = ?
        ");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        return (int) $result['total_sales'];
    }

    // zwraca liczbę klientów w bazie danych
    public static function total_customers(int $userId): int
    {
        $db = Database::connect();

        $sql = "SELECT COUNT(*) AS total FROM clients WHERE created_by = ?";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $stmt->close();

        return (int) $row['total'];
    }


    // zwraca liczbę zmówień w bazie danych
    public static function total_orders(int $userId): int
    {
        $db = Database::connect();

        $sql = "
        SELECT COUNT(*) AS total
        FROM orders o
        INNER JOIN clients c ON o.client_id = c.id
        WHERE c.created_by = ?
    ";

        $stmt = $db->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $stmt->close();

        return (int) $row['total'];
    }


    // zwraca statystyki z podziałem na branże i wskazaniem ilości związanych z nimi klientów    
    public static function getIndustryStats(int $userId): array
    {
        $db = Database::connect();

        // przygotowujemy zapytanie z filtrem po user_id
        $sql = "SELECT industry, total_clients 
            FROM clients_by_industry_stats
            WHERE user_id = ?";

        $stmt = $db->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $data;
    }


    // zwraca ranking 10 najlepszych klientów na podstawie sprzedaży
    public static function topClients(int $userId): array
    {
        $db = Database::connect();

        $sql = "SELECT client_id, company_name, nip, address, total_order_value, total_orders
            FROM top_clients_by_orders
            WHERE user_id = ?
            ORDER BY total_order_value DESC
            LIMIT 10";

        $stmt = $db->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $data;
    }


    // zwraca dane do wykresu wskazujące ilość zamówień i wizyt w każdym miesiącu do rok wcześniej
    public static function monthlyActivity(int $userId): array
    {
        $db = Database::connect();

        $stmt = $db->prepare("
            SELECT *
            FROM monthly_activity_summary
            WHERE user_id = ?
            LIMIT 4;
        ");

        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

}