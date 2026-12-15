<?php

namespace App\Discounts;

use App\Contracts\Diskon;

class DiskonPelajar implements Diskon
{
    private const PERSENTASE_BAYAR = 0.9;

    public function hitung(float $total): float
    {
        return $total * self::PERSENTASE_BAYAR;
    }
}
