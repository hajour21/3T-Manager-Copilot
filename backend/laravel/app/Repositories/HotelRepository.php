<?php

namespace App\Repositories;

use App\Models\Hotel;
use Illuminate\Database\Eloquent\Builder;

final class HotelRepository extends AbstractBusinessRepository
{
    protected function modelClass(): string
    {
        return Hotel::class;
    }

    public function search(string $term): Builder
    {
        return $this->query()->where(function (Builder $query) use ($term): void {
            $query->where('nom', 'ILIKE', "%$term%")
                ->orWhere('ville', 'ILIKE', "%$term%");
        });
    }

    public function bySupplier(int $supplierId): Builder
    {
        return $this->query()->where('fournisseur_id', $supplierId)->orderBy('id');
    }
}
