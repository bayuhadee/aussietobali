<?php

namespace App\Support;

class Price
{
    /**
     * Approximate rupiah price, rounded to the nearest IDR 5,000.
     */
    public static function idr(int $aud): string
    {
        $amount = round($aud * config('aussietobali.idr_rate') / 5000) * 5000;

        return 'IDR '.number_format($amount);
    }
}
