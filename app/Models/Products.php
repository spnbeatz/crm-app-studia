<?php
require_once __DIR__ . '/../Core/Database.php';

// klasa do obsługi zapytań związanych z produktami
class Products {
    // pobiera dane produktu na podstawie jego id
    public static function find($id): ?array {
        // połączenie z bazą
        $db = Database::connect();
        // przygotowanie zapytania
        $stmt = $db->prepare("
            SELECT * FROM products WHERE id = ?
        ");
        // przypisanie zmiennej
        $stmt->bind_param("i", $id);
        // wykonanie zapytania
        $stmt->execute();
        // pobranie i zwrócenie danych
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
        
    }
}