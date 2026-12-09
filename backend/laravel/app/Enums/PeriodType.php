<?php

namespace App\Enums;

enum PeriodType: string
{
    case TODAY = 'today';
    case YESTERDAY = 'yesterday';
    case THIS_WEEK = 'this_week';
    case PREVIOUS_WEEK = 'previous_week';
    case THIS_MONTH = 'this_month';
    case PREVIOUS_MONTH = 'previous_month';
    case THIS_QUARTER = 'this_quarter';
    case PREVIOUS_QUARTER = 'previous_quarter';
    case THIS_YEAR = 'this_year';
    case PREVIOUS_YEAR = 'previous_year';
    case CUSTOM = 'custom';
}
