<?php

namespace App\Repositories;

use App\Models\Agency;
use Illuminate\Database\Eloquent\Builder;

final class AgencyRepository extends AbstractBusinessRepository
{
    protected function modelClass(): string
    {
        return Agency::class;
    }

    public function search(string $term): Builder
    {
        return $this->query()->where(function (Builder $query) use ($term): void {
            $query->where('nom', 'ILIKE', "%$term%")
                ->orWhere('ville', 'ILIKE', "%$term%");
        });
    }
}
