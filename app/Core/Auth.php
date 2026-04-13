<?php
require_once __DIR__ . "/Jwt.php";
// klasa do pobrania danych zalogowanego użytkownika
class Auth
{
    // metoda weryfikująca token z ciasteczka i zwracająca dane użytkownika z tokenu
    public static function user(): ?object
    {
        $token = $_COOKIE['auth_token'] ?? null;
        if (!$token) return null;

        return Jwt::verify($token);
    }
}
