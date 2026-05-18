<?php

require_once __DIR__ . '/../Models/Calendar.php';
require_once __DIR__ . '/../Models/Client.php';
require_once __DIR__ . '/../Models/Orders.php';
require_once __DIR__ . '/../Core/Middleware.php';
require_once __DIR__ . '/../Core/helpers.php';

// klasa kontrolera wyświetlająca stronę indywidualną klienta
class CustomerController {

    // router: /customer?id=
    // metoda obsługująca zapytanie GET i wyświetlająca widok indywidualnego klienta
    public function index() {
        // autoryzacja
        Middleware::auth();

        // pobranie id klienta z query
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;

        // tablica kolorów branż do ładnego przedstawienia na stronie
        $industriesColors = require __DIR__ . '/../Config/industries.php';


        // jeśli nie ma id przekieruj na stronę listy klientów i wskaż błąd
        if (!$id) {
            http_response_code(400);
            echo "Brak ID klienta";
            redirect("clients");
            exit;
        }
        // dane klienta
        $customer = Client::find($id);
        // tytuł strony
        $title = "Klient - {$customer['company_name']}";
        // lista nadchodzących wizyt klienta
        $incomingVisits = Calendar::findByClient($id);
        // lista zamówień klienta
        $clientOrders = Orders::findByClient($id);
        // kolor branży
        $industryColor = $industriesColors[$customer["industry"]];
        // podstrona
        $content = __DIR__ . '/../Views/pages/customer.php';
        // layout
        require __DIR__ . '/../Views/layout/main.php';
    }
}