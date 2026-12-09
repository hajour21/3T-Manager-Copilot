<?php

namespace App\Services;

use App\DTOs\BusinessResult;

final class CustomerService
{
    public function distribution(iterable $customers, string $field): BusinessResult
    {
        if (! in_array($field, ['type', 'pays'], true)) {
            throw new \InvalidArgumentException('Attribut client non autorisé.');
        }
        $values = [];
        foreach ($customers as $customer) {
            $row = is_object($customer) ? $customer->toArray() : $customer;
            $key = (string) ($row[$field] ?? 'inconnu');
            $values[$key] = ($values[$key] ?? 0) + 1;
        }
        ksort($values);

        return new BusinessResult($values, ['indicator' => 'Répartition clients', 'dimension' => $field, 'unit' => 'clients', 'source' => 'PostgreSQL / repositories', 'warnings' => ['Les identifiants clients ne sont pas exposés.']]);
    }
}
