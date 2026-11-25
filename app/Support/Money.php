<?php

namespace App\Support;

final class Money
{
    /**
     * Format an amount in pence for display, e.g. 123456 becomes "£1,234.56".
     */
    public static function display(int $pence, string $currency = 'GBP'): string
    {
        $symbol = match ($currency) {
            'GBP' => '£',
            'EUR' => '€',
            'USD' => '$',
            default => $currency.' ',
        };

        return $symbol.number_format($pence / 100, 2);
    }

    /**
     * @deprecated Use Money::display(), which supports other currencies.
     */
    public static function format(int $pence): string
    {
        return '£'.number_format($pence / 100, 2);
    }
}
