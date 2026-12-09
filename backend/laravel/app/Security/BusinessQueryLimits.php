<?php

namespace App\Security;

use InvalidArgumentException;

final class BusinessQueryLimits
{
    public static function maxRows(): int
    {
        return self::positive('sql_max_rows');
    }

    public static function pageSize(int $requested): int
    {
        if ($requested < 1) {
            throw new InvalidArgumentException('La taille de page doit être positive.');
        }

        return min($requested, self::positive('sql_max_page_size'));
    }

    public static function parameters(array $parameters): array
    {
        if (count($parameters) > self::positive('sql_max_parameters')) {
            throw new InvalidArgumentException('Le nombre de paramètres dépasse la limite autorisée.');
        }

        return $parameters;
    }

    public static function groupings(array $groupings): array
    {
        if (count($groupings) > self::positive('sql_max_groupings')) {
            throw new InvalidArgumentException('Le nombre de regroupements dépasse la limite autorisée.');
        }

        return $groupings;
    }

    private static function positive(string $key): int
    {
        $value = (int) config("3t.$key");

        if ($value < 1) {
            throw new InvalidArgumentException("La limite de sécurité $key doit être positive.");
        }

        return $value;
    }
}
