<?php

namespace App\Repositories;

use App\Contracts\SiswaRepositoryInterface;
use PDO;

class MySqlSiswaRepository implements SiswaRepositoryInterface
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM siswa ORDER BY nama')->fetchAll();
    }
}
