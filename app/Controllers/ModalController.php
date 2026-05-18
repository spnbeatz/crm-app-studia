<?php

require_once __DIR__ . '/../Models/Calendar.php';
require_once __DIR__ . '/../Models/Reports.php';
require_once __DIR__ . '/../Models/Client.php';
require_once __DIR__ . '/../Models/Orders.php';
require_once __DIR__ . '/../Models/Products.php';
require_once __DIR__ . '/../Core/Middleware.php';

// klasa kontrolera do wyświetlania modali w aplikacji 
class ModalController
{

    // router: /modal/edit-visit
    // modal z widokiem do edycji wizyty
    public function editVisit()
    {
        // autoryzacja
        $user = Middleware::auth();
        $userId = $user->user_id ?? null;
        // znalezienie wizyty do edycji 
        $visit = Calendar::find((int) $_GET['id']);

        // pobranie listy nazw klientów i ich id 
        $clients = Client::small($userId);

        // widok modalu edycji wizyty
        require __DIR__ . '/../Views/partials/modals/visit-modal.php';
    }

    // router: /modal/create-visit
    // modal z widokiem do tworzenia nowej wizyty
    public function createVisit()
    {
        // autoryzacja
        $user = Middleware::auth();
        $userId = $user->user_id ?? null;
        // opcjonalne ID klienta (np. z karty klienta)
        $client_id = isset($_GET['client_id']) ? (int) $_GET['client_id'] : null;

        // lista klientów do selecta
        $clients = Client::small($userId);

        // widok modalu tworzenia wizyty
        require __DIR__ . '/../Views/partials/modals/visit-modal.php';
    }

    // router: /modal/edit-report
    // modal z widokiem do edycji raportu
    public function editReport()
    {
        // autoryzacja
        $user = Middleware::auth();
        $userId = $user->user_id ?? null;
        // pobranie raportu do edycji
        $report = Reports::find((int) $_GET['id']);

        // lista wizyt do przypisania raportu
        $visits = Calendar::small($userId);

        // widok modalu edycji raportu
        require __DIR__ . '/../Views/partials/modals/report-modal.php';
    }

    // router: /modal/create-report
    // modal z widokiem do tworzenia nowego raportu
    public function createReport()
    {
        // autoryzacja
        $user = Middleware::auth();
        $userId = $user->user_id ?? null;
        // opcjonalne ID wizyty
        $visit_id = isset($_GET['visit_id']) ? (int) $_GET['visit_id'] : null;

        // lista wizyt do wyboru
        $visits = Calendar::small($userId);

        // widok modalu tworzenia raportu
        require __DIR__ . '/../Views/partials/modals/report-modal.php';
    }

    // router: /modal/create-client
    // modal z widokiem do tworzenia nowego klienta
    public function createClient()
    {
        // autoryzacja
        Middleware::auth();

        // widok modalu tworzenia klienta
        require __DIR__ . '/../Views/partials/modals/client-modal.php';
    }

    // router: /modal/edit-client
    // modal z widokiem do edycji klienta
    public function editClient()
    {
        // autoryzacja
        Middleware::auth();

        // pobranie klienta do edycji
        $client = Client::find((int) $_GET['id']);

        // widok modalu edycji klienta
        require __DIR__ . '/../Views/partials/modals/client-modal.php';
    }

    // router: /modal/order
    // modal z widokiem szczegółów zamówienia
    public function showOrder(): void
    {
        // autoryzacja
        Middleware::auth();

        // pobranie zamówienia po ID
        $order = Orders::findById((int) $_GET['id']);

        // widok modalu zamówienia
        require __DIR__ . '/../Views/partials/modals/order.php';
    }

    // router: /modal/product
    // modal z widokiem szczegółów produktu
    public function showProduct(): void
    {
        // autoryzacja
        Middleware::auth();

        // pobranie produktu
        $product = Products::find((int) $_GET['id']);

        // pobranie zamówień powiązanych z produktem
        $productOrders = Orders::findByProduct((int) $product['id']);

        // widok modalu produktu
        require __DIR__ . '/../Views/partials/modals/product.php';
    }
}
