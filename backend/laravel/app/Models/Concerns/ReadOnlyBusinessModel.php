<?php

namespace App\Models\Concerns;

use LogicException;

trait ReadOnlyBusinessModel
{
    protected function denyWrite(): never
    {
        throw new LogicException('Les modèles métier sont en lecture seule.');
    }

    public function save(array $options = []): bool
    {
        $this->denyWrite();
    }

    public function update(array $attributes = [], array $options = []): bool
    {
        $this->denyWrite();
    }

    public function delete(): ?bool
    {
        $this->denyWrite();
    }

    public function forceDelete(): ?bool
    {
        $this->denyWrite();
    }

    public function increment($column, $amount = 1, array $extra = []): bool
    {
        $this->denyWrite();
    }

    public function decrement($column, $amount = 1, array $extra = []): bool
    {
        $this->denyWrite();
    }
}
