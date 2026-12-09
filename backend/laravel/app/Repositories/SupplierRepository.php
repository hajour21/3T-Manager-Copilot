<?php

namespace App\Repositories;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Builder;

final class SupplierRepository extends AbstractBusinessRepository
{
    protected function modelClass(): string
    {
        return Supplier::class;
    }

    public function findExactName(string $name): Builder
    {
        return $this->query()->where('nom', $name)->orderBy('id');
    }

    public function searchNormalizedName(string $name): Builder
    {
        return $this->query()->whereRaw('LOWER(TRIM(nom)) = LOWER(TRIM(?))', [$name])->orderBy('id');
    }

    public function filter(?string $country = null, ?string $type = null): Builder
    {
        return $this->query()
            ->when($country !== null, fn (Builder $query) => $query->where('pays', $country))
            ->when($type !== null, fn (Builder $query) => $query->where('type', $type))
            ->orderBy('id');
    }
}
