<!-- komponent paska nawigacji -->

<?php
require_once __DIR__ . '/../../Core/Auth.php';
$user = Auth::user(); // pobiera dane zalogowanego użytkownika
?>

<nav class="navbar">
    <!-- lewa sekcja paska nawigacji - wskazuje nazwę aktualnej strony -->
    <section>
        <div class="screen-name">
            <?php
            $route = $_SESSION['current_route'] ?? '';
            $iconName = 'dashboard';
            if ($route === '' || $route === 'home') {
                $iconName = 'dashboard';
            }
            elseif (str_contains($route, 'customer')) {
                $iconName = 'user';
            } else {
                $iconName = $route;
            }
            ?>

            <img src="/public/assets/icons/<?= $iconName ?>.png" alt="">
            <p><?= $title ?></p>
        </div>
    </section>

    <!-- środkowa sekcja paska nawigacji - przyciski do nawigacji po aplikacji -->
    <section>
        <a class="nav-item" href="/">
            <img src="/public/assets/icons/dashboard.png" alt="">
        </a>
        <a class="nav-item" href="/clients">
            <img src="/public/assets/icons/customer.png" alt="">
        </a>
        <a class="nav-item" href="/calendar">
            <img src="/public/assets/icons/calendar.png" alt="">
        </a>
        <a class="nav-item" href="/reports">
            <img src="/public/assets/icons/report.png" alt="">
        </a>
    </section>

    <!-- prawa sekcja paska nawigacji - obsługa powiadomień i wylogowannia użytkownika -->
    <section>
        <button class="nav-item nav-user">
            <img src="/public/assets/icons/user.png" alt="">
            <p><?= htmlspecialchars($user->email ?? 'Gość') ?></p>
        </button>
        <?php
        require_once __DIR__ . '/../../Core/Flash.php';
        $flash = Flash::get(); // pobiera nowe powiadomienie z sesji
        ?>

        <?php if ($flash): ?>
            <?php
            // jeśli jest powiadomienie w sesji - wyświetla komponent powiadomienia
            require_once __DIR__ . '/../partials/notifications/notification.php';
            ?>
        <?php endif; ?>
        <div class="nav-notification">
            <button class="nav-item" id="notification-btn">
                <img src="/public/assets/icons/notification.png" alt="Powiadomienia">
            </button>
            <?php
            // dropdown z listą powiadomień użytkownika
            require_once __DIR__ . '/../partials/notifications/notification-dropdown.php';
            ?>
        </div>

        <form action="/logout" method="POST">
            <button class="nav-item" id="logout-button">
                <img src="/public/assets/icons/logout.png" alt="">
            </button>
        </form>

    </section>
</nav>