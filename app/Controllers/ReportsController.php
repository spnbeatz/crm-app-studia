<?php

require_once __DIR__ . '/../Models/Reports.php';
require_once __DIR__ . '/../Core/Middleware.php';
require_once __DIR__ . '/../Core/helpers.php';
require_once __DIR__ . '/../Models/Notification.php';

// klasa kontrolera do zarządzania raportami
class ReportsController
{
    // router: /reports
    // wyświetla podstronę raportów w aplikacji z odpowiednimi danymi
    public function index()
    {
        // autoryzacja
        $user = Middleware::auth();
        $userId = $user->user_id ?? null;
        //tytuł strony
        $title = 'Raporty';
        // lista raportów oczekujących na akceptację
        $pendingReports = Reports::pending($userId);
        // wszystkie raporty
        $allReports = Reports::all($userId);
        // widok podstony
        $content = __DIR__ . '/../Views/pages/reports.php';
        // layout
        require __DIR__ . '/../Views/layout/main.php';
    }

    // router: /reports/create
    // metoda obsługująca zapytanie POST do tworzenia nowego raportu w bazie danych
    public function create()
    {
        // autoryzacja
        Middleware::auth();

        // sprawdzenie czy typ zapytania jest POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        // przypisanie danych przesłanych w zapytaniu
        $data = [
            'visit_id' => (int) ($_POST['visit_id'] ?? 0),
            'report_date' => $_POST['report_date'] ?? '',
            'description' => $_POST['description'] ?? '',
            'actions' => $_POST['actions'] ?? '',
            'interest_level' => $_POST['interest_level'] ?? '',
            'status' => $_POST['status'] ?? 'oczekuje na akceptację'
        ];

        // próba utworzenia raportu w bazie danych z przekazanymi danymi
        $success = Reports::create($data);

        // powiadomienie o sukcesie lub porażce
        if ($success) {
            $desc = mb_strlen($data['description']) > 20 ? mb_substr($data['description'], 0, 20) . '...' : $data['description'];
            Notification::create("success", "Pomyślnie utworzono raport - {$desc}");
        } else {
            Notification::create("error", "Błąd przy dodawaniu raportu");
        }
        // odświeżenie strony lub przekierowanie na stronę raportów
        redirect($_SESSION['current_route'] ?? '/reports');
        exit;
    }

    // router: /reports/update
    // metoda obsługująca zapytanie POST do aktualizacji raportu w bazie danych
    public function update()
    {
        // autoryzacja
        Middleware::auth();

        // sprawdzenie czy typ zapytania jes POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        // pobranie id raportu przesłanego w zapytaniu
        $id = (int) ($_POST['id'] ?? 0);
        // jeśli brak id powiadamia o porażce i odświeża stronę
        if (!$id) {
            Notification::create("error", "Nieprawidłowe ID raportu");
            redirect($_SESSION['current_route'] ?? '/reports');
            exit;
        }

        // przypisanie danych do aktualizacji raportu w bazie przesłanych w zapytaniu
        $data = [
            'visit_id' => (int) ($_POST['visit_id'] ?? 0),
            'report_date' => $_POST['report_date'] ?? '',
            'description' => $_POST['description'] ?? '',
            'actions' => $_POST['actions'] ?? '',
            'interest_level' => $_POST['interest_level'] ?? '',
            'status' => $_POST['status'] ?? 'oczekuje na akceptację'
        ];

        // próba aktualizacji raportu
        $success = Reports::update($id, $data);

        // powiadomienie o sukcesie lub porażce
        if ($success) {
            $desc = mb_strlen($data['description']) > 20 ? mb_substr($data['description'], 0, 20) . '...' : $data['description'];
            Notification::create("success", "Pomyślnie zaktualizowano raport - {$desc}");
        } else {
            Notification::create("error", "Błąd podczas aktualizacji raportu");
        }

        // odświeżenie strony
        redirect($_SESSION['current_route'] ?? '/reports');
        exit;
    }

    // router: /reports/delete
    // metoda obsługująca zapytanie typu POST do usuwania raportów w bazie danych
    public function delete(): void
    {
        // autoryzacja
        Middleware::auth();

        // sprawdzenie typu zapytania
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        // pobranie id przesłanego w zapytaniu w celu wskazania pozycji do usunięcia
        $id = (int) ($_POST['id'] ?? 0);
        // w przypadku braku id powiadomienie o porażce
        if (!$id) {
            Notification::create("error", "Nieprawidłowe ID raportu");
            redirect($_SESSION['current_route'] ?? '/reports');
            exit;
        }

        // próba usunięcia raportu
        $success = Reports::delete($id);

        // powiadomienie o sukcesie lub porażce
        if ($success) {
            Notification::create("success", "Raport został usunięty");
        } else {
            Notification::create("error", "Nie udało się usunąć raportu");
        }
        // odświeżenie strony
        redirect($_SESSION['current_route'] ?? '/reports');
        exit;
    }
}
