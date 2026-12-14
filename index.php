<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898

require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Produk.php';

$mahasiswaList = [
    new Mahasiswa(
        '24.24.029898',
        'Nia Monika Putri',
        'Pendidikan Teknologi Informasi',
        3.80
    ),
    new Mahasiswa(
        '24.24.029899',
        'Rina Kartika',
        'Pendidikan Teknologi Informasi',
        3.20
    ),
    new Mahasiswa(
        '24.24.029900',
        'Dedi Saputra',
        'Pendidikan Teknologi Informasi',
        2.90
    ),
];

echo "=== DATA MAHASISWA ===\n";
foreach ($mahasiswaList as $mahasiswa) {
    echo $mahasiswa->info() . "\n";
}

$produkList = [
    new Produk('Keyboard Mechanical', 450000, 10),
    new Produk('Mouse Wireless', 150000, 15),
];

echo "\n=== DATA PRODUK ===\n";
foreach ($produkList as $produk) {
    echo $produk->info() . "\n";
}
