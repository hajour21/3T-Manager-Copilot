<?php

namespace App\Enums;

enum BookingStatus: string
{
    case CONFIRMEE = 'confirmée';
    case ANNULEE = 'annulée';
}
