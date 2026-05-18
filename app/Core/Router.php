<?php

// klasa do zarządzania trasami na stronie
class Router
{
    // metoda kierująca na odpowiednią trasę
    public static function route(string $url): void
    {
        // zarejestrowane routy w aplikacji ze wskazaniem kontrolera i metody obsługującej
        $routes = [
            '' => ['HomeController', 'index'],
            'home' => ['HomeController', 'index'],
            'customer' => ['CustomerController', 'index'],

            'login' => ['AuthController', 'login'],
            'register' => ['AuthController', 'register'],
            'logout' => ['AuthController', 'logout'],

            'clients' => ['ClientController', 'index'],
            'clients/create' => ['ClientController', 'create'],
            'clients/update' => ['ClientController', 'update'],
            'clients/delete' => ['ClientController', 'delete'],

            'calendar' => ['CalendarController', 'index'],
            'calendar/update-status' => ['CalendarController', 'updateStatus'],
            'calendar/update' => ['CalendarController', 'update'],
            'calendar/create' => ['CalendarController', 'create'],
            'calendar/delete' => ['CalendarController', 'delete'],
            'calendar/fetch-day' => ['CalendarController', 'fetchDayVisits'],
            'calendar/fetch-month' => ['CalendarController', 'fetchMonthVisits'],

            'reports' => ['ReportsController', 'index'],
            'reports/update' => ['ReportsController', 'update'],
            'reports/create' => ['ReportsController', 'create'],
            'reports/delete' => ['ReportsController', 'delete'],

            'modal/create-client' => ['ModalController', 'createClient'],
            'modal/edit-client' => ['ModalController', 'editClient'],
            'modal/edit-visit' => ['ModalController', 'editVisit'],
            'modal/create-visit' => ['ModalController', 'createVisit'],
            'modal/edit-report' => ['ModalController', 'editReport'],
            'modal/create-report' => ['ModalController', 'createReport'],
            'modal/order' => ['ModalController', 'showOrder'],
            'modal/product' => ['ModalController', 'showProduct'],

            'statistics/get-industry-stats' => ['StatisticsController', 'getIndustryStats'],
            'statistics/top-clients' => ['StatisticsController', 'topClients'],
            'statistics/monthly-activity' => ['StatisticsController', 'monthlyActivity'],


        ];

        // jeśli nie ma takiej trasy zwróć komunikat o braku
        if (!isset($routes[$url])) {
            http_response_code(404);
            echo '404 Not Found';
            return;
        }

        [$controller, $method] = $routes[$url]; // wybiera odpowiednią parę kontrolera i metody z listy
        require_once "./app/Controllers/$controller.php"; // importuje odpowiedni kontroler
        try {
            (new $controller)->$method(); // wywołuje metodę kontrolera
        } catch (Exception $e) {
            http_response_code(500);
            echo '500 Internal Server Error: ' . $e->getMessage();
        }
        (new $controller)->$method(); // wywołuje metodę kontrolera
    }
}

