<?php
declare(strict_types=1);
define('DEBUG_PBO', true);
require 'Mahasiswa.php';

$m = new MahasiswaReguler('003', 'Budi', 'TI');
echo htmlspecialchars($m->tampil(), ENT_QUOTES, 'UTF-8') . '<br>';
echo htmlspecialchars($m->tampil('lengkap'), ENT_QUOTES, 'UTF-8') . '<br>';
$m->setNama('Budi Baru');
echo htmlspecialchars($m->getNama(), ENT_QUOTES, 'UTF-8') . '<br>';

$daftar = [
    new MahasiswaReguler('004', 'Rina', 'TI'),
    new MahasiswaBeasiswa('005', 'Doni', 'TI'),
    new MahasiswaPrestasi('006', 'Salsa', 'TI')
];
foreach ($daftar as $objek) {
    echo htmlspecialchars($objek->jenis() . ' - ' . tampilUKT($objek), ENT_QUOTES, 'UTF-8') . '<br>';
}
unset($objek, $daftar, $m);
echo 'Eksperimen selesai. Periksa log PHP untuk jejak destructor.';
