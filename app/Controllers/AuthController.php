<?php

require_once __DIR__ . '/../Models/Session.php';
require_once __DIR__ . '/../Core/helpers.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Core/Jwt.php';
require_once __DIR__ . '/../Validators/AuthValidator.php';
require_once __DIR__ . '/../Helpers/view.php';
require_once __DIR__ . '/../Services/AuthService.php';
require_once __DIR__ . '/../Helpers/request.php';


// klasa kontrolera do zarządzania autoryzacją i autentykacją użytkowników
class AuthController
{
    public function register(): void
    {
        if (isGet()) {
            view('register');
            return;
        }

        AuthService::register($_POST);
        redirect('login');
    }

    public function login()
    {
        if (isGet()) {
            view('pages/login');
            return;
        }

        if (!AuthService::login($_POST['email'], $_POST['password'])) {
            $error = 'Nieprawidłowy email lub hasło';
            view('pages/login', ['error' => $error]);
            return;
        }

        // przekierowanie na stronę główną
        redirect('');
        exit;
    }

    public function logout(): void
    {
        if (isPost()) {
            $token = $_COOKIE['auth_token'] ?? null;

            if ($token) {
                AuthService::logout();
            }

            redirect('login');
            exit;
        }

    }
}

