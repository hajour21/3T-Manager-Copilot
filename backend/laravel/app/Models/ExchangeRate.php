<?php

namespace App\Models;

final class ExchangeRate extends BusinessModel
{
    protected $table = 'exchange_rates';

    protected $primaryKey = null;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $casts = [
        'date_taux' => 'immutable_date:Y-m-d',
        'taux_tnd' => 'decimal:4',
    ];
}
