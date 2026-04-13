<?php

// klasa do obsługi powiadomień
class Flash
{
    //metoda która dodaje nowe powiadomienie do sesji
    public static function add(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    // metoda która zwraca powiadomienie oraz usuwa je z sesji
    public static function get(): ?array
    {
        if (!isset($_SESSION['flash'])) {
            return null;
        }

        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']); // 🔥 flash znika po odczycie
        return $flash;
    }
}
