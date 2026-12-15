<?php

namespace App\Discounts;

use App\Contracts\Diskon;

class TanpaDiskon implements Diskon
{
    public function hitung(float $total): float
    {
        return $total;
    }
}
