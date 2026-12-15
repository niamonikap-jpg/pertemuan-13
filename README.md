# Lab Sheet Pertemuan 13: Prinsip SOLID dan Clean Code

- **Nama:** Nia Monika Putri
- **NIM:** 24.24.029898
- **Program Studi:** Pendidikan Teknologi Informasi
- **Fakultas:** Fakultas Bahasa Ilmu Pengetahuan dan Teknologi
- **Universitas:** Universitas Muhammadiyah Palangkaraya

## Tabel Analisis Masalah, Prinsip SOLID, dan Perbaikan

| No | Masalah / Code Smell pada Kode Awal | Prinsip SOLID / Clean Code | Perbaikan yang Dilakukan |
|----|-------------------------------------|----------------------------|--------------------------|
| 1 | `Kasir::bayar()` menggunakan percabangan `if ($jenis === 'pelajar') elseif ($jenis === 'member')` sehingga harus diubah setiap kali ada jenis diskon baru. | **OCP (Open/Closed Principle)** | Membuat kontrak `interface Diskon` dan memisahkan setiap aturan diskon ke class terpisah (`DiskonPelajar`, `DiskonMember`, `TanpaDiskon`). |
| 2 | `Kasir` bergantung langsung pada string jenis diskon dan logika konkret di dalam method `bayar()`. | **DIP (Dependency Inversion Principle)** | Mengubah parameter `Kasir::bayar(float $total, Diskon $d)` agar bergantung pada abstraksi `Diskon`, bukan detail implementasi. |
| 3 | Satu class menangani logika transaksi sekaligus seluruh rumus perhitungan berbagai macam diskon. | **SRP (Single Responsibility Principle)** | Memisahkan tanggung jawab: `Kasir` hanya memproses pembayaran, sementara tiap class `Diskon*` hanya menghitung potongan harga. |
| 4 | Angka literal seperti `0.9` dan `5000` ditulis langsung di dalam kondisi (*Magic Number*). | **Clean Code (No Magic Numbers)** | Mengganti angka mentah menjadi konstanta bermakna (`PERSENTASE_BAYAR`, `POTONGAN_MEMBER`). |
| 5 | Service yang membuat instance repository secara langsung (`new MySqlSiswaRepository()`) sulit diuji tanpa database nyata. | **DIP & Dependency Injection** | Menyuntikkan `SiswaRepositoryInterface` melalui constructor `RaporService` sehingga dapat diuji memakai `FakeSiswaRepository`. |

## Cara Menjalankan & Mengunggah ke GitHub

1. Jalankan `composer dump-autoload` di folder proyek.
2. Jalankan contoh pengujian via CLI atau server lokal:
   ```bash
   php public/index.php
   
