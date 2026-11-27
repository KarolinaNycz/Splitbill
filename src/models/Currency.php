<?php

declare(strict_types=1);

namespace App\Model;

enum Currency: string
{
    case PLN = 'PLN';
    case EUR = 'EUR';
    case USD = 'USD';
    case GBP = 'GBP';
    case CHF = 'CHF';

    public function displayUnit(): string
    {
        return $this === self::PLN ? 'zł' : $this->value;
    }
}
