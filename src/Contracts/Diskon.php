<?php

namespace App\Contracts;

interface Diskon
{
    public function hitung(float $total): float;
}
