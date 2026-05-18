<?php

require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Session.php';
require_once __DIR__ . '/../Core/Jwt.php';
require_once __DIR__ . '/../Services/CookieService.php';

class AuthService
{
    public static function register(array $_POST): void
    {

        $errors = AuthValidator::validateRegister($_POST);

        if ($errors) {
            view('register', ['errors' => $errors]);
            return;
        }
        $success = UserRepository::create($_POST);
        if (!$success) {
            view('register', ['error' => 'Rejestracja nie powiodła się']);
            return;
        } else {
            redirect('login');
            exit;
        }

    }
    public static function login(string $email, string $password): bool
    {
        $user = User::attempt($email, $password);

        if (!$user) {
            return false;
        }

        $ttl = 3600;

        $token = Jwt::generate([
            'user_id' => $user->id,
            'role' => $user->role,
            'email' => $user->email,
            'exp' => time() + $ttl
        ]);

        Session::create($user->id, $token, $ttl);
        CookieService::setAuthCookie($token, $ttl);

        return true;
    }

    public static function logout(): void
    {
        $token = $_COOKIE['auth_token'] ?? null;

        if ($token) {
            Session::revoke($token);
            CookieService::clearAuthCookie();
        }
    }
}