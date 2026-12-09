<?php

namespace App\Models;

use App\Enums\BookingChannel;
use App\Enums\BookingStatus;
use App\Enums\Currency;
use App\Enums\ProductType;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Booking extends BusinessModel
{
    protected $table = 'bookings';

    protected $casts = [
        'id' => 'integer',
        'date_creation' => 'immutable_date:Y-m-d',
        'date_service' => 'immutable_date:Y-m-d',
        'agence_id' => 'integer',
        'client_id' => 'integer',
        'fournisseur_id' => 'integer',
        'hotel_id' => 'integer',
        'prix_net' => 'decimal:2',
        'prix_vente' => 'decimal:2',
        'produit' => ProductType::class,
        'statut' => BookingStatus::class,
        'canal' => BookingChannel::class,
        'devise' => Currency::class,
    ];

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class, 'agence_id', 'id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id', 'id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'fournisseur_id', 'id');
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'hotel_id', 'id');
    }

    /**
     * Composite lookup; this is intentionally not an Eloquent belongsTo relation.
     * Both date_creation and devise are always required for the lookup.
     */
    public function exchangeRate(): ?ExchangeRate
    {
        return ExchangeRate::query()
            ->whereDate('date_taux', $this->getRawOriginal('date_creation'))
            ->where('devise', $this->getRawOriginal('devise'))
            ->first();
    }
}
