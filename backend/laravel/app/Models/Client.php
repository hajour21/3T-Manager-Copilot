<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

final class Client extends BusinessModel
{
    protected $table = 'clients';

    protected $casts = [
        'id' => 'integer',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'client_id', 'id');
    }
}
