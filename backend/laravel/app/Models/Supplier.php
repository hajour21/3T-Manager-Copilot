<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

final class Supplier extends BusinessModel
{
    protected $table = 'fournisseurs';

    protected $casts = [
        'id' => 'integer',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'fournisseur_id', 'id');
    }

    public function hotels(): HasMany
    {
        return $this->hasMany(Hotel::class, 'fournisseur_id', 'id');
    }
}
