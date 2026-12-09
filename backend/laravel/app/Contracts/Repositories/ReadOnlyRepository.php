<?php

namespace App\Contracts\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ReadOnlyRepository
{
    public function find(int $id): ?object;

    public function paginate(int $perPage = 25): LengthAwarePaginator;

    public function count(): int;
}
