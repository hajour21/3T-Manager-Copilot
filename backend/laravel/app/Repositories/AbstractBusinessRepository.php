<?php

namespace App\Repositories;

use App\Contracts\Repositories\ReadOnlyRepository;
use App\Models\BusinessModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

abstract class AbstractBusinessRepository implements ReadOnlyRepository
{
    /** @return class-string<BusinessModel> */
    abstract protected function modelClass(): string;

    public function find(int $id): ?object
    {
        return $this->query()->find($id);
    }

    public function paginate(int $perPage = 25): LengthAwarePaginator
    {
        return $this->query()->orderBy('id')->paginate($perPage);
    }

    public function count(): int
    {
        return $this->query()->count();
    }

    protected function query(): Builder
    {
        $model = $this->modelClass();

        return $model::query();
    }
}
