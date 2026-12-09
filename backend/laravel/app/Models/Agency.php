<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

final class Agency extends BusinessModel
{
    protected $table = 'agencies';

    protected $casts = [
        'id' => 'integer',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'agence_id', 'id');
    }
}
