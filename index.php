<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Models\Buku;
use App\Models\Anggota;
use App\Services\Peminjaman;

$buku = new Buku("Clean Code");
$anggota = new Anggota("Siti Aminah");
$peminjaman = new Peminjaman();

echo $peminjaman->pinjam($buku, $anggota) . PHP_EOL;
echo "Anggota terdaftar pada: " . $anggota->getCreatedAt() . PHP_EOL;
