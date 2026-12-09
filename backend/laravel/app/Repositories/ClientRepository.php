<?php

namespace App\Repositories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Builder;

final class ClientRepository extends AbstractBusinessRepository
{
    protected function modelClass(): string
    {
        return Client::class;
    }

    public function search(string $term): Builder
    {
        return $this->query()->where(function (Builder $query) use ($term): void {
            $query->where('type', 'ILIKE', "%$term%")
                ->orWhere('pays', 'ILIKE', "%$term%");
        });
    }
}
