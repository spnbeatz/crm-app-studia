<?php
// app/Core/Database.php

// klasa do zarządzania połączeniem z bazą danych
class Database
{
    // zmienna przechowująca połaczenie z bazą
    private static ?mysqli $connection = null;

    // metoda tworząca połączenie do bazy danych
    public static function connect(): mysqli
    {
        if (self::$connection === null) {
            self::$connection = new mysqli(
                'localhost', // host
                'root', // uzytkownik
                '', // haslo
                'mydatabase' // nazwa bazy danych
            );

            if (self::$connection->connect_error) {
                die('Błąd połączenia: ' . self::$connection->connect_error);
            }

            self::$connection->set_charset('utf8mb4');
        }

        return self::$connection;
    }
}
