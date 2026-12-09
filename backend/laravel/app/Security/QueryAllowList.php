<?php

namespace App\Security;

use InvalidArgumentException;

final class QueryAllowList
{
    private const COLUMNS = [
        'id', 'date_creation', 'date_service', 'produit', 'statut', 'canal',
        'agence_id', 'client_id', 'fournisseur_id', 'prix_net', 'prix_vente',
        'devise', 'hotel_id',
    ];

    private const GROUPINGS = ['produit', 'statut', 'canal', 'devise', 'agence_id', 'fournisseur_id', 'hotel_id'];

    private const AGGREGATIONS = ['count', 'sum_prix_net', 'sum_prix_vente'];

    public static function column(string $value): string
    {
        return self::from($value, self::COLUMNS, 'colonne');
    }

    public static function grouping(string $value): string
    {
        return self::from($value, self::GROUPINGS, 'regroupement');
    }

    public static function aggregation(string $value): string
    {
        return self::from($value, self::AGGREGATIONS, 'agrégation');
    }

    public static function direction(string $value): string
    {
        $normalized = strtolower($value);

        if (! in_array($normalized, ['asc', 'desc'], true)) {
            throw new InvalidArgumentException('Direction de tri non autorisée.');
        }

        return $normalized;
    }

    private static function from(string $value, array $allowed, string $label): string
    {
        if (! in_array($value, $allowed, true)) {
            throw new InvalidArgumentException("$label non autorisé.");
        }

        return $value;
    }
}
