<?php

namespace App\Repositories;

use App\Contracts\SiswaRepositoryInterface;

class FakeSiswaRepository implements SiswaRepositoryInterface
{
    public function findAll(): array
    {
        return [
            ['nis' => '001', 'nama' => 'Andi Pratama', 'nilai' => 85],
            ['nis' => '002', 'nama' => 'Budi Santoso', 'nilai' => 95],
        ];
    }
}
