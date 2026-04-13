<?php

require_once __DIR__ . '/../Core/Database.php';

// klasa do obsługi zapytań związanych z zamówieniami
class Orders
{
    // pobiera zamówienia na podstawie id klienta
    public static function findByClient(int $client_id): array
    {
        // połączenie z bazą
        $db = Database::connect();
        // przygotowanie zapytania
        $stmt = $db->prepare("
            SELECT * FROM client_orders_view WHERE client_id = ?
        ");
        // przypisanie zmiennych
        $stmt->bind_param('i', $client_id);
        // wykonanie zapytania
        $stmt->execute();
        // pobranie i zwrócenie wyników
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
        
    }
    // pobiera zamówienie na podstawie id zamówienia
    public static function findById(int $id): array
    {
        // połączenie z bazą
        $db = Database::connect();
        // przygotowanie zapytania
        $stmt = $db->prepare('SELECT * FROM client_orders_view WHERE order_id = ?');
        // przypisanie zmiennych
        $stmt->bind_param('i', $id);
        // wykonanie zapytania
        $stmt->execute();
        // pobranie danych i zwrócenie
        return $stmt->get_result()->fetch_assoc();
    }

    // pobiera zamówienia na podstawie id produktu
    public static function findByProduct(int $product_id): array
    {
        // połączenie z bazą
        $db = Database::connect();
        // przygotowanie zapytania
        $stmt = $db->prepare('SELECT * FROM client_orders_view WHERE product_id = ?');
        // przypisanie zmiennych
        $stmt->bind_param('i', $product_id);
        // wykonanie zapytania
        $stmt->execute();
        // pobranie danych i zwrócenie
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}