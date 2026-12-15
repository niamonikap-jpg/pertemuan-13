<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Discounts\DiskonMember;
use App\Discounts\DiskonPelajar;
use App\Discounts\TanpaDiskon;
use App\Repositories\FakeSiswaRepository;
use App\Services\Kasir;
use App\Services\RaporService;

header('Content-Type: text/plain; charset=utf-8');

echo "=== Identitas Mahasiswa ===\n";
echo "Nama : Nia Monika Putri\n";
echo "NIM  : 24.24.029898\n";
echo "Prodi: Pendidikan Teknologi Informasi, FBIPT, UMPR\n\n";

// 1. Uji OCP & DIP pada Kasir
$kasir = new Kasir();
$totalBelanja = 100000;

echo "=== Hasil Refactor Kasir (OCP & DIP) ===\n";
echo "Total Awal    : Rp " . number_format($totalBelanja, 0, ',', '.') . "\n";
echo "Diskon Pelajar: Rp " . number_format($kasir->bayar($totalBelanja, new DiskonPelajar()), 0, ',', '.') . "\n";
echo "Diskon Member : Rp " . number_format($kasir->bayar($totalBelanja, new DiskonMember()), 0, ',', '.') . "\n";
echo "Tanpa Diskon  : Rp " . number_format($kasir->bayar($totalBelanja, new TanpaDiskon()), 0, ',', '.') . "\n\n";

// 2. Uji Dependency Injection pada RaporService
$raporService = new RaporService(new FakeSiswaRepository());
echo "=== Hasil Dependency Injection RaporService ===\n";
echo "Rata-rata Nilai Siswa: " . $raporService->rataRata() . "\n";
