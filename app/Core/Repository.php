<?php

abstract class Repository
{
    protected static function db(): mysqli
    {
        return Database::connect();
    }

    protected static function execute(string $sql, string $types = '', ...$params): bool
    {
        $stmt = self::db()->prepare($sql);

        if ($types) {
            $stmt->bind_param($types, ...$params);
        }

        return $stmt->execute();
    }

    protected static function fetchOne(string $sql, string $types = '', ...$params): ?array
    {
        $stmt = self::db()->prepare($sql);

        if ($types) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    protected static function fetchAll(string $sql, string $types = '', ...$params): array
    {
        $stmt = self::db()->prepare($sql);

        if ($types) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }


}