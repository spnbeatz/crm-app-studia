<!-- komponent elementu listy powiadomień -->

<div class="notification-item">
    <img src="/public/assets/icons/<?= htmlspecialchars($notificationItem['type']) ?>.png" alt="">
    <p class="message"><?= htmlspecialchars($notificationItem['message']) ?></p>
    <p class="notification-date"><?= date('d-m-Y H:i', strtotime($notificationItem['created_at'])) ?></p>
</div>
