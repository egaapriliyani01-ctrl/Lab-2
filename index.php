<?php

declare(strict_types=1);

require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Produk.php';

$mahasiswaList = [
    new Mahasiswa('24.24.032958', 'Ega Apriliani', 'Pendidikan Teknologi Informasi', 3.80),
    new Mahasiswa('24.24.032255', 'Rahmansyah', 'Pendidikan Teknologi Informasi', 3.20),
    new Mahasiswa('24.24.031635', 'M. Fitriannur Akbar', 'Pendidikan Teknologi Informasi', 2.90),
];

foreach ($mahasiswaList as $mhs) {
    echo $mhs->info() . "\n";
}

echo str_repeat('-', 70) . "\n";

$produkList = [
    new Produk('Keyboard Mechanical', 350000, 10),
    new Produk('Mouse Wireless', 125000, 15),
];

foreach ($produkList as $produk) {
    echo $produk->info() . "\n";
}
