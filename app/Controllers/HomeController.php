<?php

require_once __DIR__ . '/../Models/Calendar.php';
require_once __DIR__ . '/../Models/Reports.php';
require_once __DIR__ . '/../Models/Statistics.php';
require_once __DIR__ . '/../Core/Middleware.php';

// klasa kontrollera strony głównej aplikacji
class HomeController
{
    // router: /
    // wyświetla stronę główną aplikacji z potrzebnymi danymi
    public function index(): void
    {
        // autoryzacja
        $user = Middleware::auth();
        $userId = $user->user_id ?? null;
        // nadchodzące wizyty
        $upcomingVisits = Calendar::upcoming($userId);
        // raporty oczekujące na akceptację
        $pendingReports = Reports::pending($userId);
        // najczęściej kupowane produkty
        $mostPurchasedProducts = Statistics::most_purchased($userId);
        // całkowita ilość klientów
        $totalCustomers = Statistics::total_customers($userId);
        // całkowita ilość zamówień
        $totalOrders = Statistics::total_orders($userId);
        // suma wartości zrealizowanych zamówień w aktualnym miesiącu
        $totalSales = Statistics::month_sale_summary($userId);
        // tytuł strony
        $title = 'Strona główna';
        // podstrona
        $content = __DIR__ . '/../Views/pages/home.php';
        // layout
        require __DIR__ . '/../Views/layout/main.php';
    }
}
