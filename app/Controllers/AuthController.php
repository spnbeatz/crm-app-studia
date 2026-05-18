<?php

require_once __DIR__ . '/../Models/Session.php';
require_once __DIR__ . '/../Core/helpers.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Core/Jwt.php';

// klasa kontrolera do zarządzania autoryzacją i autentykacją użytkowników
class AuthController
{

    // router: /register
    // metoda renderująca widok do rejestracji użytkowników w przypadku zapytania GET
    // w przypadku zapytania POST metoda sprawdza wymagane dane, jeśli są nieprawidłowe przekierowuje
    // spowrotem do do widoku rejestracji z komunikatem błędu, który zostanie wyświetlony
    // jeśli dane są prawidłowe następuje próba rejestracji za pomocą metody ::register() z modelu User
    // w przypadku sukcesu rejestracji, przekierowuje do routa /login
    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            require __DIR__ . '/../Views/pages/register.php';
            return;
        }

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirmation'] ?? '';

        // sprawdzenie wymaganych pól
        if (!$email || !$password || !$passwordConfirm) {
            $error = 'Wszystkie pola są wymagane';
            require __DIR__ . '/../Views/pages/register.php';
            return;
        }

        // minimalna długość hasła
        if (strlen($password) < 8) {
            $error = 'Hasło musi mieć min. 8 znaków';
            require __DIR__ . '/../Views/pages/register.php';
            return;
        }

        // porównanie hasła i potwierdzenia
        if ($password !== $passwordConfirm) {
            $error = 'Hasła nie są takie same';
            require __DIR__ . '/../Views/pages/register.php';
            return;
        }

        // próba rejestracji
        $user = User::register($email, $password);

        if (!$user) {
            $error = 'Email jest już zajęty';
            require __DIR__ . '/../Views/pages/register.php';
            return;
        }

        // przekierowanie po sukcesie
        redirect('login');
        exit;
    }


    // router: /login
    // metoda kontrollera obsługująca logikę logowania użytkowników
    // w przypadku zapytania GET, renderuje widok z formularzem logowania
    // w przypadku zapytania POST następuje próba zalogowania użytkownika,
    // jesli się nie powiedzie odsyła do routa /login z komunikatem błędu
    // w przypadku powodzenia zostaje wygenerowany token, następnie tworzona jest sesja użytkownika w bazie danych
    // token jest zapisany do ciasteczka o nazwie 'auth_token'
    // oraz strona jest przekierowywana na strone główną: '/'
    
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            require __DIR__ . '/../Views/pages/login.php';
            return;
        }

        // próba logowania użytkownika
        $user = User::attempt($_POST['email'], $_POST['password']);


        if (!$user) {
            $error = 'Nieprawidłowy email lub hasło';

            require __DIR__ . '/../Views/pages/login.php';
            return;
        }
        // czas życia tokenu, po którym użytkownik zostaje wylogowany - 3600s => 1h
        $ttl = 3600;

        // generowanie tokenu z klasy Jwt
        $token = Jwt::generate([
            'user_id' => $user->id,
            'role' => $user->role,
            'email' => $user->email,
            'exp' => time() + $ttl
        ]);

        // tworzenie sesji
        Session::create($user->id, $token, $ttl);

        // ustawienie ciasteczka
        setcookie('auth_token', $token, [
            'expires' => time() + 3600,
            'path' => '/',
            'secure' => true,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        // przekierowanie na stronę główną
        redirect('');
        exit;
    }

    // router: /logout
    // metoda obsługująca wylogowanie użytkownika na stronie
    // obsługuje jedynie zapytanie POST
    // bierze token z ciasteczka, jeśli istnieje to za pomocą metody revoke() modelu Session
    // unieważnia sesję w bazie danych
    // następnie usuwa token z ciasteczka i przekierowuje na stronę logowania
    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_COOKIE['auth_token'] ?? null;

            if ($token) {
                Session::revoke($token);
            }

            setcookie('auth_token', '', [
                'expires' => time() - 3600,
                'path' => '/',
                'secure' => true,
                'httponly' => true,
                'samesite' => 'Lax'
            ]);

            redirect('login');
            exit;
        }

    }
}
