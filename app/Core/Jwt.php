<?php

// klasa zarządzająca logiką obsługi tokenów
class Jwt
{
    
    private static string $secret = 'SUPER_SECRET_KEY';

    // metoda, która generuje token na podstawie przekazanych danych
    public static function generate(array $payload): string
    {
        $header = base64_encode(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
        $payload = base64_encode(json_encode($payload));

        $signature = hash_hmac(
            'sha256',
            "$header.$payload",
            self::$secret,
            true
        );

        return "$header.$payload." . base64_encode($signature);
    }

    // metoda weryfikująca token i zwracająca dane zapisane w nim
    public static function verify(string $token): ?object
    {
        [$header, $payload, $signature] = explode('.', $token);

        $valid = base64_encode(hash_hmac(
            'sha256',
            "$header.$payload",
            self::$secret,
            true
        ));

        if (!hash_equals($valid, $signature)) {
            return null;
        }

        $data = json_decode(base64_decode($payload));

        if (isset($data->exp) && $data->exp < time()) {
            return null;
        }

        return $data;
    }
}
