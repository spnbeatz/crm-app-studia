<?php

class UserRepository extends Repository
{
    public static function create(array $data): bool
    {
        return self::execute(
            "INSERT INTO users (email, password, created_at)
             VALUES (?, ?, NOW())",
            'ss',
            $data['email'],
            $data['password']
        );
    }
}