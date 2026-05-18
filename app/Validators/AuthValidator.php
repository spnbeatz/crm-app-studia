<?php

class AuthValidator
{
    public static function validateRegister(array $data): string
    {
        $error = "";

        if (empty($data['email']) || empty($data['password']) || empty($data['password_confirmation'])) {
            $error = 'Wszystkie pola są wymagane';
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $error = 'Niepoprawny email';
        }

        if (strlen($data['password'] ?? '') < 8) {
            $error = 'Hasło musi mieć min. 8 znaków';
        }

        if (($data['password'] ?? '') !== ($data['password_confirmation'] ?? '')) {
            $error = 'Hasła nie są takie same';
        }

        return $error;
    }
}