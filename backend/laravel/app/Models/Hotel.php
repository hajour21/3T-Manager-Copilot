<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Hotel extends BusinessModel
{
    protected $table = 'hotels';

    protected $casts = [
        'id' => 'integer',
        'fournisseur_id' => 'integer',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'fournisseur_id', 'id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'hotel_id', 'id');
    }

    public function getStarRatingAttribute(): mixed
    {
        return $this->attributes['etoiles'] ?? $this->attributes['étoiles'] ?? null;
    }
}
