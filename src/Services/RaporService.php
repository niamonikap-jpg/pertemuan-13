<?php

namespace App\Services;

use App\Contracts\SiswaRepositoryInterface;

class RaporService
{
    public function __construct(
        private SiswaRepositoryInterface $repo
    ) {}

    public function rataRata(): float
    {
        $nilai = array_column($this->repo->findAll(), 'nilai');

        return $nilai ? array_sum($nilai) / count($nilai) : 0.0;
    }
}
