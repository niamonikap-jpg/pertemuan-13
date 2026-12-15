<?php

namespace App\Discounts;

use App\Contracts\Diskon;

class DiskonMember implements Diskon
{
    private const POTONGAN_MEMBER = 5000.0;

    public function hitung(float $total): float
    {
        return max(0.0, $total - self::POTONGAN_MEMBER);
    }
}
