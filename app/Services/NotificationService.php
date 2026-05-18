<?php

require_once __DIR__ . '/../Models/Notification.php';

class NotificationService {
    public static function flash(string $type, string $message): void {
        Notification::create($type, $message);
    }
}
