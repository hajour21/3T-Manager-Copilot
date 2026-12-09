<?php

namespace App\Services;

use App\DTOs\EntityCandidate;
use Illuminate\Support\Str;

final class EntityResolutionService
{
    public function findCandidates(string $entity, string $term, iterable $records): array
    {
        $needle = $this->normalize($term);
        $candidates = [];

        foreach ($records as $record) {
            $data = is_object($record) ? $record->toArray() : $record;
            $label = (string) ($data['nom'] ?? $data['name'] ?? $data['ville'] ?? '');
            $country = (string) ($data['pays'] ?? '');

            if ($needle !== '' && ! str_contains($this->normalize($label), $needle) && ! str_contains($this->normalize($country), $needle)) {
                continue;
            }

            $candidates[] = new EntityCandidate($entity, $data['id'], $label, $data);
        }

        return $candidates;
    }

    public function normalize(string $value): string
    {
        return Str::lower(trim(Str::ascii($value)));
    }
}
