<?php

namespace App\Enums;

enum BudgetType: string
{
    case HOURLY = 'hourly';
    case FIXED = 'fixed';
}