<?php

namespace App\Services;

use App\DTOs\BusinessResult;
use LogicException;

final class DestinationService
{
    public function analyze(iterable $bookings): BusinessResult
    {
        throw new LogicException('Analyse indisponible : aucune colonne destination vérifiée dans bookings. Les vols et transferts ne sont pas associés arbitrairement à une destination.');
    }
}
