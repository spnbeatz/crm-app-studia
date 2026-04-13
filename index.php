<?php
declare(strict_types=1);
session_start();

// lista routów, które chcemy śledzić
$allowedRoutes = [
    '', 
    'home', 
    'clients', 
    'customer/(\d+)', 
    'calendar', 
    'reports'
];

// pobranie aktualnego routa
$url = $_GET['url'] ?? '';

// sprawdzenie, czy $url pasuje do któregoś ze wzorców
$matchesAllowed = false;
foreach ($allowedRoutes as $pattern) {
    // jeśli wzorzec zawiera regex np. (\d+)
    if (preg_match('#^' . $pattern . '$#', $url)) {
        $matchesAllowed = true;
        break;
    }
}

// zapisujemy tylko jeśli dozwolony
if ($matchesAllowed) {
    $_SESSION['previous_route'] = $_SESSION['current_route'] ?? null;
    $_SESSION['current_route'] = $url;
}

require_once __DIR__ . '/app/Core/Router.php';
Router::route($url);
