<?php

require_once __DIR__ . '/../Models/Client.php';
require_once __DIR__ . '/../Models/Notification.php';
require_once __DIR__ . '/../Core/Middleware.php';
require_once __DIR__ . '/../Core/helpers.php';

// klasa kontrolera do zarządzania klientami w bazie danych oraz renderowania list klientów
class ClientController
{
    // router: /clients
    // metoda renerująca widok z listą klientów

    public function index(): void
    {
        // autoryzacja
        $user = Middleware::auth();
        $userId = $user->user_id ?? null;
        // tytuł strony
        $title = 'Klienci';
        // lista klientów
        $clientsList = Client::all($userId);
        // widok podstrony
        $content = __DIR__ . '/../Views/pages/clients.php';
        // layout
        require __DIR__ . '/../Views/layout/main.php';
    }

    // router: /clients/create
    // metoda obsługująca zapytanie POST w celu utworzenia nowego klienta w bazie danych
    public function create(): void
    {
        // autoryzacja
        Middleware::auth();

        // sprawdzenie typu zapytania
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        // próba utworzenia klienta
        $clientId = Client::create($_POST);

        // powiadomienie o błędzie w przypadku niepowodzenia i przekierowanie na aktualną stronę
        if (!$clientId) {
            Notification::create(
                'error',
                'Błąd podczas tworzenia klienta'
            );
            redirect($_SESSION['current_route'] ?? '/clients');
            exit;
        }

        // powiadomienie o sukcesie
        Notification::create(
            'success',
            "Pomyślnie utworzono klienta {$_POST['company_name']}"
        );
        // przekierowanie na stronę nowo utworzonego klienta
        redirect('customer?id=' . $clientId);
        exit;
    }

    // router: /clients/update
    // metoda obsługująca zapytanie POST w celu aktualizacji wybranego klienta w bazie danych

    public function update(): void
    {
        // autoryzacja użytkownika
        Middleware::auth();

        // sprawdzenie typu zapytania
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        // pobranie id klienta w celu wskazania krotki do usunięcia
        $clientId = (int) ($_POST['id'] ?? 0);
        // jeśli nie ma id - powiadomienie porażce i przekierowanie na stronę /clients
        if (!$clientId) {
            Notification::create(
                'error',
                'Brak ID klienta'
            );
            redirect('clients');
            exit;
        }

        // przekazanie danych przesłanych w zapytaniu do metody modelu aktualizującej klienta
        $success = Client::update($clientId,$_POST);

        // jeśli się nie powiedzie tworzy powiadomienie o porażce i przekierowuje na stronę klienta
        if (!$success) {
            Notification::create(
                'error',
                'Błąd podczas aktualizacji klienta'
            );
            redirect('customer?id=' . $clientId);
            exit;
        }

        // w przypadku sukcesu powiadamia o nim i przekierowuje na stronę klienta
        Notification::create(
            'success',
            "Dane klienta {$_POST['company_name']} zostały zaktualizowane"
        );

        redirect('customer?id=' . $clientId);
        exit;
    }

    // router: /clients/delete
    // metoda obsługująca zapytanie POST w celu usunięcia klienta z bazy danych
    public function delete(): void
    {
        // autoryzacja
        Middleware::auth();

        // sprawdzenie typu zapytania
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        // pobranie id do wskazania która krotka ma być usunięta 
        $id = (int) ($_POST['id'] ?? 0);
        // powiadomienie o nieprawidlowym id i przekierowanie na stronę listy klientów
        if (!$id) {
            Notification::create(
                'error',
                'Nieprawidłowe ID klienta'
            );
            redirect('clients');
            exit;
        }

        // próba usunięcia z bazy danych
        $success = Client::delete($id);

        // powiadomienie o porażce jeśli się nie udało i przekierowanie na stronę klientów
        if (!$success) {
            Notification::create(
                'error',
                'Nie udało się usunąć klienta'
            );
            redirect('clients');
            exit;
        }

        // powiadomienie o sukcesie i przekierowanie na stronę klientów
        Notification::create(
            'success',
            "Klient o numerze id {$id} został usunięty"
        );

        redirect('clients');
        exit;
    }
}

