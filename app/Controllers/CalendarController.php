<?php

require_once __DIR__ . '/../Models/Calendar.php';
require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Core/Middleware.php';
require_once __DIR__ . '/../Core/helpers.php';
require_once __DIR__ . '/../Models/Notification.php';
require_once __DIR__ . '/../Helpers/view.php';
require_once __DIR__ . '/../Helpers/request.php';
require_once __DIR__ . '/../Helpers/visitRequest.php';
require_once __DIR__ . '/../Services/NotificationService.php';
require_once __DIR__ . '/../Services/CalendarService.php';

// klasa kontrolera do wyświetlania kalendarza oraz obsługi CRUD
class CalendarController
{

    // router: /calendar
    // metoda renderująca widok kalendarza - /Views/pages/calendar.php
    // przekazuje odpowiednie dane do widoku
    // przed wejściem na podstronę, autoryzuje użytkownika
    public function index(): void
    {
        // autoryzacja
        $user = Middleware::auth();
        $userId = $user->user_id ?? null;

        // tytuł strony
        $title = 'Kalendarz';
        // dzisiejsza data
        $today = date('Y-m-d');
        // wizyty dzisiejszego dnia
        $todayVisits = CalendarService::fetchDayVisits($today, $userId) ?: [];
        // podstrona
        $content = __DIR__ . '/../Views/pages/calendar.php';
        // layout
        require __DIR__ . '/../Views/layout/main.php';
    }

    // router: /calendar/create
    // metoda obsługująca zapytanie POST do tworzenia nowej wizyty w bazie danych
    // przed utworzeniem wizyty, sprawdza czy użytkownik jest zalogowany i czy zapytanie jest typu POST
    // następnie pobiera dane przesłane w zapytaniu i przypisuje do tablicy $data
    // po czym przekazuje dane do metody modelu Calendar obsługującą tworzenie wizyty
    // w przypadku powodzenia zostaje utworzone powiadomienie o sukcesie
    // oraz gdy się nie powiedzie - o porażce
    // po skończonym procesie przekierowuje na aktualną stronę
    public function create(): void
    {

        Middleware::auth();

        if (!isPost()) {
            http_response_code(405);
            exit('Method not allowed');
        }

        CalendarService::createVisit($_POST);

        redirect($_SESSION['current_route'] ?? '/calendar');
        exit;
    }

    // router: /calendar/update
    // metoda obsługująca zapytanie typu POST do aktualizacji danych wizyty w bazie danych

    public function update(): void
    {

        Middleware::auth();

        if (!isPost()) {
            http_response_code(405);
            exit('Method not allowed');
        }

        CalendarService::updateVisit($_POST);

        redirect($_SESSION['current_route'] ?? '/calendar');
        exit;
    }


    // router: /calendar/delete
    // metoda obsługująca zapytanie POST w celu usunięcia wizyty z bazy danych
    public function delete(): void
    {
        // autoryzacja użytkownika
        Middleware::auth();

        if (!isPost()) {
            http_response_code(405);
            exit('Method not allowed');
        }

        CalendarService::deleteVisit($_POST['id']);

        redirect($_SESSION['current_route']);
        exit;
    }

    // router: /calendar/update-status
    // metoda do szybkiej aktualizacji statusu wizyty
    public function updateStatus(): void
    {
        header('Content-Type: application/json');

        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);

        if (!$data || !isset($data['id'], $data['status'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Invalid payload']);
            exit;
        }

        $success = CalendarService::updateStatus((int) $data['id'], $data['status']);
        echo json_encode(['success' => $success]);
        exit;
    }

    // router: /calendar/fetch-day
    // metoda pobierająca wizyty dla danego dnia
    public function fetchDayVisits(): void
    {
        
        // autoryzacja
        $user = Middleware::auth();
        $userId = $user->user_id ?? null;
        header('Content-Type: application/json');
        $date = $_GET['date'] ?? null;

        if (!$date) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Brak daty']);
            exit;
        }

        $visits = CalendarService::fetchDayVisits($date, $userId);
        echo json_encode(['success' => true, 'visits' => $visits ?: []]);
        exit;
    }

    // router: /calendar/fetch-month
    // metoda pobierająca wizyty dla wybranego zakresu dat
    public function fetchMonthVisits(): void
    {
        header('Content-Type: application/json');

        $dateFrom = $_GET['date_from'] ?? null;
        $dateTo = $_GET['date_to'] ?? null;

        if (!$dateFrom || !$dateTo) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Brak parametrów date_from lub date_to']);
            exit;
        }

        $visits = CalendarService::fetchMonthVisits($dateFrom, $dateTo);
        echo json_encode(['success' => true, 'visits' => $visits ?: []]);
        exit;
    }
}
