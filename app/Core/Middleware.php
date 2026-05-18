<?php

require_once __DIR__ . '/../Models/Session.php';
require_once __DIR__ . '/Jwt.php';
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/helpers.php';

// klasa do autoryzacji użytkowników i przyznawania dostępów do zasobów
class Middleware
{
    // metoda która przekierowuje na stronę logowania w przypadku nie spełnienia jednego z trzech warunków
    public static function auth(): ?object
    {
        $token = $_COOKIE['auth_token'] ?? null;
        if (!$token) {
            redirect('login');
        }

        $payload = Jwt::verify($token);
        if (!$payload) {
            redirect('login');
        }

        if (!Session::isValid($token)) {
            redirect('login');
        }

        return Auth::user();
    }

}
