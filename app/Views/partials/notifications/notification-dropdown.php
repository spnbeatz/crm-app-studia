<!-- komponent dropdown z listą ostatnich powiadomień -->

<?php
require_once __DIR__ . '/../../../Models/Notification.php';
$notifications = Notification::get(15); // pobiera z bazy 15 najnowszych powiadomień
?>

<div class="notification-dropdown" id="notification-dropdown">
    <p class="dropdown-title">Powiadomienia</p>
    <ul id="notification-list">
        <?php if (!empty($notifications)): ?>
            <?php foreach ($notifications as $notification): ?>
                <?php
                // przekazujemy pojedyncze powiadomienie do komponentu
                $notificationItem = $notification;
                require __DIR__ . '/notification-item.php';
                ?>
            <?php endforeach; ?>
        <?php else: ?>
            <li class="notification-item info">Brak powiadomień</li>
        <?php endif; ?>
    </ul>
</div>
