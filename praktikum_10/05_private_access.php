<?php
class Mahasiswa {
    private $nama = "Andi";
    private $nilai = 85;
    public function getNama() { return $this->nama; }
    public function getNilai() { return $this->nilai; }
}
$objek = new Mahasiswa();
echo "Nama : " . $objek->getNama() . "<br>";
echo "Nilai : " . $objek->getNilai();

// Eksperimen terpisah: echo $objek->nilai;
// Akan menghasilkan error karena property bersifat private.
