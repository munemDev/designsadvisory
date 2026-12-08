<?php

namespace App\Support;

final class Money
{
    public static function format(?int $cents, ?string $currency = null): string
    {
        $currency ??= Brand::get('currency', 'USD');
        $symbol = match ($currency) {
            'USD', 'CAD', 'AUD' => '$', 'GBP' => '£', 'EUR' => '€', default => $currency.' ',
        };
        $cents ??= 0;
        $value = $cents / 100;

        return $symbol.number_format($value, fmod($value, 1.0) === 0.0 ? 0 : 2);
    }
}
