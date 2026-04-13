<?php

require_once __DIR__ . '/../Models/Statistics.php';
require_once __DIR__ . '/../Core/Middleware.php';

// klasa kontrolera do obsługi statystyk w aplikacji
// metody zwracają dane w formacie JSON do wykorzystania np. w wykresach
class StatisticsController
{

    // router: /statistics/get-industry-stats
    // zwraca statystyki klientów / wizyt pogrupowane wg branży
    public function getIndustryStats(): void
    {
        // autoryzacja
        $user = Middleware::auth();
        $userId = $user->user_id ?? null;
        // ustawienie nagłówka na JSON
        header('Content-Type: application/json');

        // pobranie danych z modelu
        $stats = Statistics::getIndustryStats($userId);

        // zwrot danych do frontendu
        echo json_encode($stats);
    }

    // router: /statistics/top-clients
    // zwraca listę klientów z największą liczbą wizyt / zamówień
    public function topClients(): void
    {
        // autoryzacja
        $user = Middleware::auth();
        $userId = $user->user_id ?? null;
        // ustawienie nagłówka na JSON
        header('Content-Type: application/json');

        // pobranie danych z modelu
        $stats = Statistics::topClients($userId);

        // zwrot danych do frontendu
        echo json_encode($stats);
    }

    // router: /statistics/monthly-activity
    // zwraca statystyki aktywności w podziale na miesiące
    public function monthlyActivity(): void
    {
        // autoryzacja
        $user = Middleware::auth();
        $userId = $user->user_id ?? null;
        // ustawienie nagłówka na JSON
        header('Content-Type: application/json');

        // pobranie danych z modelu
        $stats = Statistics::monthlyActivity($userId);

        // zwrot danych do frontendu
        echo json_encode($stats);
    }
}
